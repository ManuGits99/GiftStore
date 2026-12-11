<?php
$trackingNumber = '';
$trackingMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trackingNumber = isset($_POST['tracking_number']) && is_string($_POST['tracking_number'])
        ? trim($_POST['tracking_number'])
        : '';

    if ($trackingNumber === '' || strlen($trackingNumber) > 100) {
        $trackingMessage = 'Please enter a valid tracking number.';
    } else {
        $trackingMessage = 'Online tracking is not available yet. Please contact us for an update on your order.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Track your Gift Store order.">
    <title>Track your order | Gift Store</title>
    <link rel="icon" type="image/png" href="assets/logo/gift-store-logo.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body class="tracking-page">
    <header class="tracking-header">
        <a href="index.php" aria-label="Gift Store home">
            <img src="assets/logo/gift-store-logo.png" alt="Gift Store">
        </a>
    </header>

    <div class="tracking-notice">
        Enter the tracking number from your shipping confirmation email or SMS to track your order.
    </div>

    <main class="tracking-main">
        <section class="tracking-card" aria-labelledby="tracking-title">
            <div class="tracking-card__content">
                <h1 id="tracking-title">Track your order</h1>

                <?php if ($trackingMessage !== '') { ?>
                    <p class="tracking-message" role="status"><?php echo htmlspecialchars($trackingMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php } ?>

                <form class="tracking-form" action="track-your-order.php" method="post">
                    <label class="sr-only" for="tracking-number">Tracking number</label>
                    <input id="tracking-number" name="tracking_number" type="text" placeholder="Tracking number" maxlength="100" required value="<?php echo htmlspecialchars($trackingNumber, ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit">Track</button>
                </form>
            </div>
        </section>

        <section class="tracking-safety" aria-labelledby="tracking-safety-title">
            <h2 id="tracking-safety-title">Beware of fraudulent calls and messages!</h2>
            <p>
                For order assistance, contact us at <a href="tel:+919175298148">+91-9175298148</a>
                or <a href="mailto:manasbapat55@gmail.com">manasbapat55@gmail.com</a>.
                Please be cautious of unexpected requests for payments or personal details.
            </p>
        </section>
    </main>

    <footer class="tracking-footer">
        <nav aria-label="Help links">
            <a href="contact-us.php">Contact Us</a>
            <a href="refund-return.php">Returns</a>
            <a href="terms-service.php">Terms</a>
            <a href="privacy-policy.php">Privacy</a>
        </nav>
        <div class="tracking-footer__social" aria-label="Social media">
            <a href="https://www.facebook.com/manas.bapat.31/" aria-label="Facebook">
                <img src="assets/icons/social-facebook.svg" alt="">
            </a>
            <a href="https://x.com/Manas_07_msd" aria-label="X">
                <img src="assets/icons/social-x.svg" alt="">
            </a>
        </div>
    </footer>
</body>
</html>
