#!/bin/sh
# Container entry point (Railway runs the Dockerfile, which runs this).

# Send queued newsletter signups to Buttondown once a minute. Each run is a
# fresh PHP process, so one failure never stops the loop.
(
  while true; do
    php bin/sync-subscribers.php || echo "sync-subscribers exited with an error" >&2
    sleep 60
  done
) &

# PHP's built-in server handles one request at a time unless it is given
# worker processes. Override with the PHP_CLI_SERVER_WORKERS variable on Railway.
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
exec php -S 0.0.0.0:${PORT:-8080} -t public router.php
