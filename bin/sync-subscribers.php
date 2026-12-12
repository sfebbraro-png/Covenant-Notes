<?php
// Sends locally stored subscribers to Buttondown. start.sh runs this once a
// minute, so a signup never waits on the email service.
//
// synced:  0 = waiting (retried on the next run)
//          1 = accepted by Buttondown, or already on the list there
//         -1 = rejected by Buttondown (invalid or blocked address); not retried
if (PHP_SAPI !== 'cli') exit(1);

date_default_timezone_set('America/New_York');
require __DIR__ . '/../public/lib/db.php';
require __DIR__ . '/../public/lib/helpers.php';

$api_key = newsletter_api_key();
if ($api_key === '') exit(0);

// Leave pre-rotation entries without a verifiable signup IP for review.
$pending = db()->query('SELECT id, email, signup_ip FROM subscribers WHERE synced = 0 AND signup_ip IS NOT NULL ORDER BY id LIMIT 50')->fetchAll();
$mark = db()->prepare('UPDATE subscribers SET synced = ?, signup_ip = NULL WHERE id = ?');

foreach ($pending as $row) {
    $ch = curl_init('https://api.buttondown.com/v1/subscribers');
    curl_setopt_array($ch, array(
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(array('email_address' => $row['email'], 'ip_address' => $row['signup_ip'])),
        CURLOPT_HTTPHEADER => array(
            'Authorization: Token ' . $api_key,
            'Content-Type: application/json',
        ),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
    ));
    $body = (string)curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Buttondown explains a refusal in a JSON body, usually {"code": "..."}.
    // Log only that code (or the field names), never the address itself.
    $reply = json_decode($body, true);
    $reason = is_array($reply)
        ? (isset($reply['code']) && is_string($reply['code']) ? $reply['code'] : 'fields: ' . implode(',', array_keys($reply)))
        : 'no JSON body';

    if ($code >= 200 && $code < 300) {
        $mark->execute(array(1, $row['id']));
    } elseif ($code === 409 || stripos($reason, 'already') !== false || stripos($reason, 'exists') !== false) {
        $mark->execute(array(1, $row['id']));
    } elseif ($code === 429 || $code === 0 || $code >= 500 || $code === 401 || $code === 403) {
        // Rate limited, unreachable, server error or a bad key: stop here and
        // leave everything queued for the next run.
        fwrite(STDERR, "sync-subscribers: Buttondown returned HTTP $code ($reason), will retry\n");
        break;
    } else {
        $mark->execute(array(-1, $row['id']));
        fwrite(STDERR, "sync-subscribers: subscriber {$row['id']} rejected (HTTP $code, $reason)\n");
    }
}
