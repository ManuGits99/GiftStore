<?php
require __DIR__ . '/includes/auth.php';
startStoreSession();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$pageTitle = 'My account | Gift Store';
require __DIR__ . '/includes/header.php';
?>
<section class="account-auth">
    <h1>My Account</h1>
    <p>Welcome, <?php echo escapeStoreText($_SESSION['user_name']); ?>.</p>
    <form action="logout.php" method="post">
        <input type="hidden" name="form_token" value="<?php echo escapeStoreText($_SESSION['form_token']); ?>">
        <button class="account-auth__submit" type="submit">Log out</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
