<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/push.php';
if (is_file(__DIR__ . '/../includes/push.local.php')) {
    require __DIR__ . '/../includes/push.local.php';
}

if ($argc < 3 || strlen($argv[1]) > 100 || strlen($argv[2]) > 240) {
    fwrite(STDERR, "Usage: php tools/send-push.php \"Title\" \"Message\" [relative-page]\n");
    exit(1);
}
$destination = $argv[3] ?? './';
if (!preg_match('#\A(?:\./|[A-Za-z0-9_-]+\.php)\z#', $destination)) {
    fwrite(STDERR, "Destination must be ./ or a local PHP page.\n");
    exit(1);
}

$database = storeDatabase();
$publicKey = getenv('GIFTSTORE_VAPID_PUBLIC_KEY');
$privateKey = getenv('GIFTSTORE_VAPID_PRIVATE_KEY');
$subject = getenv('GIFTSTORE_VAPID_SUBJECT');
if (!$database || !$publicKey || !$privateKey || !$subject) {
    fwrite(STDERR, "Database and VAPID environment variables are required.\n");
    exit(1);
}

try {
    $push = new Minishlink\WebPush\WebPush(array('VAPID' => array(
        'subject' => $subject,
        'publicKey' => $publicKey,
        'privateKey' => $privateKey
    )), array(), 15, array('allow_redirects' => false));
    $payload = json_encode(array('title' => $argv[1], 'body' => $argv[2], 'url' => $destination), JSON_THROW_ON_ERROR);
    $subscriptions = $database->query('SELECT id, endpoint, public_key, auth_secret FROM push_subscriptions');
    $sent = 0;
    $failed = 0;
    $expired = 0;
    while ($row = $subscriptions->fetch()) {
        if (!validPushEndpoint($row['endpoint'])) {
            $failed++;
            continue;
        }
        try {
            $subscription = Minishlink\WebPush\Subscription::create(array(
                'endpoint' => $row['endpoint'],
                'keys' => array('p256dh' => $row['public_key'], 'auth' => $row['auth_secret']),
                'contentEncoding' => 'aes128gcm'
            ));
            $report = $push->sendOneNotification($subscription, $payload);
            if ($report->isSuccess()) {
                $sent++;
            } elseif ($report->isSubscriptionExpired()) {
                $database->prepare('DELETE FROM push_subscriptions WHERE id = ? AND endpoint = ?')->execute(array($row['id'], $row['endpoint']));
                $expired++;
            } else {
                $failed++;
            }
        } catch (Throwable $exception) {
            $failed++;
        }
    }
    fwrite(STDOUT, "Accepted: $sent; expired subscriptions removed: $expired; failed: $failed.\n");
    if ($failed > 0) exit(2);
} catch (Throwable $exception) {
    fwrite(STDERR, "Push sending could not start. Check PHP extensions and configuration.\n");
    exit(1);
}
