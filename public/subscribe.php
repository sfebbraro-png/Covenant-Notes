<?php
require_once __DIR__ . '/lib/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/#subscribe');
csrf_check();

$return = '/';
// Only ever return to a post on this site: the clean /the-slug form, or the
// older query-string form. Anything else falls back to the homepage.
if (isset($_POST['return'])
    && (preg_match('#^/[a-z0-9][a-z0-9-]*$#', $_POST['return'])
        || strpos($_POST['return'], '/post.php?post=') === 0)) {
    $return = $_POST['return'];
}
$sep = strpos($return, '?') === false ? '?' : '&';

if (($_POST['company_website'] ?? '') !== '') {
    redirect($return . $sep . 'subscribed=1#subscribe');
}

$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect($return . $sep . 'sub_error=' . rawurlencode('Please enter a valid email address.') . '#subscribe');
}

$ip = newsletter_ip();
if (!$ip) {
    http_response_code(503);
    exit('Please try subscribing again later.');
}
db()->prepare('INSERT INTO subscribers (email, signup_ip) VALUES (?, ?)
               ON CONFLICT(email) DO UPDATE SET signup_ip = excluded.signup_ip
               WHERE subscribers.synced = 0 AND subscribers.signup_ip IS NULL')
    ->execute(array($email, $ip));

// The email service is contacted by bin/sync-subscribers.php, which the
// container runs every minute. Doing it here made every signup wait on
// Buttondown and tied up a server worker while it did.

redirect($return . $sep . 'subscribed=1#subscribe');
