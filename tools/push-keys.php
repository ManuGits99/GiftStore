<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../vendor/autoload.php';

$keys = Minishlink\WebPush\VAPID::createVapidKeys();
fwrite(STDOUT, "Keep the private key secret. Configure these as hosting environment variables:\n");
fwrite(STDOUT, 'GIFTSTORE_VAPID_PUBLIC_KEY=' . $keys['publicKey'] . "\n");
fwrite(STDOUT, 'GIFTSTORE_VAPID_PRIVATE_KEY=' . $keys['privateKey'] . "\n");
