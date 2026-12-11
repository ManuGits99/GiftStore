<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/mailer.php';
startStoreSession();

$errors = array();
$submitted = false;
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $database = storeDatabase();
    $baseUrl = rtrim((string) getenv('GIFTSTORE_BASE_URL'), '/');
    $baseParts = parse_url($baseUrl);

    if (!validStoreToken()) {
        $errors[] = 'Your session expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (!$database || !$baseParts || ($baseParts['scheme'] ?? '') !== 'https' || empty($baseParts['host'])
        || isset($baseParts['user']) || isset($baseParts['query']) || isset($baseParts['fragment'])) {
        $errors[] = 'Password reset is temporarily unavailable. Please try again later.';
    } else {
        try {
            $ipHash = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
            $statement = $database->prepare('SELECT COUNT(*) FROM password_reset_requests WHERE ip_hash = ? AND requested_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)');
            $statement->execute(array($ipHash));
            if ((int) $statement->fetchColumn() < 5) {
                $database->prepare('INSERT INTO password_reset_requests (ip_hash) VALUES (?)')->execute(array($ipHash));
                $statement = $database->prepare('SELECT id, email FROM users WHERE email = ? AND password_hash IS NOT NULL LIMIT 1');
                $statement->execute(array($email));
                $user = $statement->fetch();
                if ($user) {
                    $token = bin2hex(random_bytes(32));
                    $statement = $database->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE)) ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash), expires_at = VALUES(expires_at)');
                    $statement->execute(array($user['id'], hash('sha256', $token)));
                    $link = $baseUrl . '/reset-password.php?token=' . urlencode($token);
                    $body = "A password reset was requested for your Gift Store account.\n\n";
                    $body .= "Use this link within 30 minutes:\n" . $link . "\n\n";
                    $body .= "If you did not request this, you can ignore this email.";
                    sendStoreMail('Reset your Gift Store password', $body, '', '', $user['email']);
                }
            }
            $submitted = true;
        } catch (PDOException $exception) {
            error_log('Gift Store password reset request failed.');
            $errors[] = 'Password reset is temporarily unavailable. Please try again later.';
        }
    }
}

$pageTitle = 'Forgot password | Gift Store';
require __DIR__ . '/includes/header.php';
?>
<section class="account-auth">
    <h1>Reset password</h1>
    <?php if ($submitted) { ?>
        <p role="status">If an eligible account exists, a reset link will be sent to its email address. Please check your inbox.</p>
    <?php } else { ?>
        <p>Enter your email address and we will send you a reset link.</p>
        <?php foreach ($errors as $error) { ?>
            <p class="account-auth__error" role="alert"><?php echo escapeStoreText($error); ?></p>
        <?php } ?>
        <form class="account-auth__form" method="post" action="forgot-password.php">
            <input type="hidden" name="form_token" value="<?php echo escapeStoreText($_SESSION['form_token']); ?>">
            <label class="sr-only" for="reset-email">E-mail</label>
            <input id="reset-email" name="email" type="email" placeholder="E-mail" autocomplete="email" maxlength="190" required value="<?php echo escapeStoreText($email); ?>">
            <button class="account-auth__submit" type="submit">Send reset link</button>
        </form>
    <?php } ?>
    <p class="account-auth__switch"><a href="login.php">Back to login</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
