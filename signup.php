<?php
require __DIR__ . '/includes/auth.php';
startStoreSession();
if (!empty($_SESSION['user_id'])) {
    header('Location: account.php');
    exit;
}
$errors = array();
$name = '';
$email = '';
if (!empty($_SESSION['auth_message'])) {
    $errors[] = $_SESSION['auth_message'];
    unset($_SESSION['auth_message']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $database = storeDatabase();
    if (!validStoreToken()) $errors[] = 'Session expired. Please try again.';
    if ($name === '' || strlen($name) > 120) $errors[] = 'Please enter a valid name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8 || strlen($password) > 72) $errors[] = 'Password must be 8 to 72 characters.';
    if ($password !== (string) ($_POST['confirm_password'] ?? '')) $errors[] = 'Passwords do not match.';
    if (!$database) $errors[] = 'Registration is temporarily unavailable.';
    if (!$errors) {
        try {
            $statement = $database->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $statement->execute(array($name, $email, password_hash($password, PASSWORD_DEFAULT)));
            signInStoreUser(array('id' => $database->lastInsertId(), 'name' => $name));
            header('Location: account.php');
            exit;
        } catch (PDOException $exception) {
            $errors[] = $exception->getCode() === '23000' ? 'An account with this email already exists. Please log in.' : 'Registration is temporarily unavailable.';
        }
    }
}
$pageTitle = 'Create account | Gift Store';
require __DIR__ . '/includes/header.php';
?>
<section class="account-auth">
    <h1>Create an account</h1>
    <p>Please enter your details to register:</p>
    <?php foreach ($errors as $error) { ?>
        <p class="account-auth__error" role="alert"><?php echo escapeStoreText($error); ?></p>
    <?php } ?>
    <form class="account-auth__form" action="signup.php" method="post">
        <input type="hidden" name="form_token" value="<?php echo escapeStoreText($_SESSION['form_token']); ?>">
        <label class="sr-only" for="signup-name">Name</label>
        <input id="signup-name" name="name" placeholder="Name" autocomplete="name" maxlength="120" required value="<?php echo escapeStoreText($name); ?>">
        <label class="sr-only" for="signup-email">E-mail</label>
        <input id="signup-email" name="email" type="email" placeholder="E-mail" autocomplete="email" maxlength="190" required value="<?php echo escapeStoreText($email); ?>">
        <label class="sr-only" for="signup-password">Password</label>
        <input id="signup-password" name="password" type="password" placeholder="Password" autocomplete="new-password" minlength="8" maxlength="72" required>
        <label class="sr-only" for="signup-confirm">Confirm password</label>
        <input id="signup-confirm" name="confirm_password" type="password" placeholder="Confirm password" autocomplete="new-password" minlength="8" maxlength="72" required>
        <button class="account-auth__submit" type="submit">Create account</button>
    </form>
    <a class="account-auth__google" href="google-auth.php?mode=signup"><img src="assets/icons/google.svg" alt=""> Sign up with Google</a>
    <p class="account-auth__switch">Already registered? <a href="login.php">Login</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
