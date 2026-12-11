<?php
require __DIR__ . '/includes/auth.php';
startStoreSession();
if (!empty($_SESSION['user_id'])) {
    header('Location: account.php');
    exit;
}

$errors = array();
$email = '';
if (!empty($_SESSION['auth_message'])) {
    $errors[] = $_SESSION['auth_message'];
    unset($_SESSION['auth_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $database = storeDatabase();
    if (!validStoreToken()) {
        $errors[] = 'Session expired. Please try again.';
    } elseif (!$database) {
        $errors[] = 'Login is temporarily unavailable.';
    } else {
        try {
            $ipHash = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
            $attempts = $database->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)');
            $attempts->execute(array($ipHash));
            if ((int) $attempts->fetchColumn() >= 10) {
                $errors[] = 'Too many attempts. Please try again later.';
            } else {
                $database->prepare('INSERT INTO login_attempts (ip_hash) VALUES (?)')->execute(array($ipHash));
                $statement = $database->prepare('SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1');
                $statement->execute(array($email));
                $user = $statement->fetch();
                if ($user && $user['password_hash'] && password_verify($password, $user['password_hash'])) {
                    signInStoreUser($user);
                    header('Location: account.php');
                    exit;
                }
                $errors[] = 'Email or password is incorrect.';
            }
        } catch (PDOException $exception) {
            error_log('Gift Store login failed.');
            $errors[] = 'Login is temporarily unavailable.';
        }
    }
}

$pageTitle = 'Login | Gift Store';
require __DIR__ . '/includes/header.php';
?>
<section class="account-auth">
    <h1>Login</h1>
    <p>Please enter your e-mail and password:</p>
    <?php foreach ($errors as $error) { ?>
        <p class="account-auth__error" role="alert"><?php echo escapeStoreText($error); ?></p>
    <?php } ?>
    <form class="account-auth__form" action="login.php" method="post">
        <input type="hidden" name="form_token" value="<?php echo escapeStoreText($_SESSION['form_token']); ?>">
        <label class="sr-only" for="login-email">E-mail</label>
        <input id="login-email" name="email" type="email" placeholder="E-mail" autocomplete="email" required value="<?php echo escapeStoreText($email); ?>">
        <label class="sr-only" for="login-password">Password</label>
        <input id="login-password" name="password" type="password" placeholder="Password" autocomplete="current-password" required>
        <a class="account-auth__forgot" href="forgot-password.php">Forgot password?</a>
        <button class="account-auth__submit" type="submit">Login</button>
    </form>
    <a class="account-auth__google" href="google-auth.php?mode=login"><img src="assets/icons/google.svg" alt=""> Sign in with Google</a>
    <p class="account-auth__switch">New customer? <a href="signup.php">Create an account</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
