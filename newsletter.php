<?php
session_start();
require_once __DIR__ . '/includes/mailer.php';

$message = 'Subscription is temporarily unavailable. Please try again later.';

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['form_token'], $_SESSION['form_token'])
    && is_string($_POST['form_token'])
    && hash_equals($_SESSION['form_token'], $_POST['form_token'])) {
    $email = trim((string) ($_POST['email'] ?? ''));
    $host = getenv('GIFTSTORE_DB_HOST') ?: 'localhost';
    $database = getenv('GIFTSTORE_DB_NAME');
    $username = getenv('GIFTSTORE_DB_USER');
    $password = getenv('GIFTSTORE_DB_PASS') ?: '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $message = 'Please enter a valid email address.';
    } elseif ($database && $username) {
        try {
            $connection = new PDO('mysql:host=' . $host . ';dbname=' . $database . ';charset=utf8mb4', $username, $password, array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false
            ));
            $statement = $connection->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)');
            $statement->execute(array($email));
            if ($statement->rowCount() > 0) {
                sendStoreMail('New newsletter subscription', "New subscriber: " . $email, $email);
            }
            $message = 'Thank you for subscribing!';
        } catch (PDOException $exception) {
            error_log('Gift Store newsletter subscription failed.');
        }
    }
}

$_SESSION['newsletter_message'] = $message;
header('Location: index.php#newsletter');
exit;
