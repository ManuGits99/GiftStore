<?php
require __DIR__ . '/includes/auth.php';
startStoreSession();
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

if (isset($_GET['token'])) {
    unset($_SESSION['password_reset_hash']);
    if (is_string($_GET['token']) && preg_match('/\A[a-f0-9]{64}\z/', $_GET['token'])) {
        $_SESSION['password_reset_hash'] = hash('sha256', $_GET['token']);
    }
    header('Location: reset-password.php');
    exit;
}

$errors = array();
$success = false;
$validLink = false;
$database = storeDatabase();
$tokenHash = $_SESSION['password_reset_hash'] ?? '';
if ($database && $tokenHash !== '') {
    try {
        $statement = $database->prepare('SELECT user_id FROM password_resets WHERE token_hash = ? AND expires_at > NOW() LIMIT 1');
        $statement->execute(array($tokenHash));
        $validLink = (bool) $statement->fetch();
    } catch (PDOException $exception) {
        error_log('Gift Store password reset verification failed.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validLink) {
    $password = (string) ($_POST['password'] ?? '');
    if (!validStoreToken()) $errors[] = 'Your session expired. Please try again.';
    if (strlen($password) < 8 || strlen($password) > 72) $errors[] = 'Password must be 8 to 72 characters.';
    if ($password !== (string) ($_POST['confirm_password'] ?? '')) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        try {
            $database->beginTransaction();
            $statement = $database->prepare('SELECT user_id FROM password_resets WHERE token_hash = ? AND expires_at > NOW() FOR UPDATE');
            $statement->execute(array($tokenHash));
            $reset = $statement->fetch();
            if ($reset) {
                $database->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute(array(password_hash($password, PASSWORD_DEFAULT), $reset['user_id']));
                $database->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute(array($reset['user_id']));
                $database->commit();
                unset($_SESSION['password_reset_hash']);
                $success = true;
            } else {
                $database->rollBack();
                $validLink = false;
            }
        } catch (PDOException $exception) {
            if ($database->inTransaction()) $database->rollBack();
            error_log('Gift Store password reset update failed.');
            $errors[] = 'Password reset is temporarily unavailable. Please try again.';
        }
    }
}

$pageTitle = 'Choose a new password | Gift Store';
require __DIR__ . '/includes/header.php';
?>
<section class="account-auth">
    <h1>New password</h1>
    <?php if ($success) { ?>
        <p role="status">Your password has been updated. You can now log in.</p>
    <?php } elseif (!$validLink) { ?>
        <p>This reset link is invalid or has expired. Please request a new one.</p>
        <p class="account-auth__switch"><a href="forgot-password.php">Request a reset link</a></p>
    <?php } else { ?>
        <p>Enter and confirm your new password.</p>
        <?php foreach ($errors as $error) { ?>
            <p class="account-auth__error" role="alert"><?php echo escapeStoreText($error); ?></p>
        <?php } ?>
        <form class="account-auth__form" action="reset-password.php" method="post">
            <input type="hidden" name="form_token" value="<?php echo escapeStoreText($_SESSION['form_token']); ?>">
            <label class="sr-only" for="new-password">New password</label>
            <input id="new-password" name="password" type="password" placeholder="New password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <label class="sr-only" for="confirm-password">Confirm password</label>
            <input id="confirm-password" name="confirm_password" type="password" placeholder="Confirm password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <button class="account-auth__submit" type="submit">Update password</button>
        </form>
    <?php } ?>
    <p class="account-auth__switch"><a href="login.php">Back to login</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
