<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(array(
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ));
    session_start();
}
require_once __DIR__ . '/includes/mailer.php';

$errors = array();
$success = !empty($_SESSION['contact_success']);
unset($_SESSION['contact_success']);
$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if (!isset($_SESSION['form_token'], $_POST['form_token']) || !is_string($_POST['form_token']) || !hash_equals($_SESSION['form_token'], $_POST['form_token'])) {
        $errors[] = 'Your session expired. Please refresh and try again.';
    }
    if ($name === '' || strlen($name) > 100 || preg_match('/[\r\n]/', $name)) {
        $errors[] = 'Please enter a valid name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($message === '' || strlen($message) > 5000) {
        $errors[] = 'Please enter a message of up to 5000 characters.';
    }

    if (!$errors) {
        $body = "Name: " . $name . "\nEmail: " . $email . "\n\nMessage:\n" . $message;
        if (sendStoreMail('New contact enquiry', $body, $email, $name)) {
            $_SESSION['contact_success'] = true;
            header('Location: contact-us.php#contact-form');
            exit;
        } else {
            $errors[] = 'Your message could not be sent. Please try again later.';
        }
    }
}

$pageTitle = 'Contact Us | Gift Store';
require __DIR__ . '/includes/header.php';
?>
<section class="contact-page">
    <div class="contact-page__heading">
        <p class="contact-page__eyebrow">We're here for you</p>
        <h1>Let's get in touch.</h1>
        <p>Questions about a gift or an order? We'd love to help.</p>
    </div>

    <div class="contact-page__layout">
        <aside class="contact-details" aria-labelledby="contact-details-title">
            <p class="contact-details__eyebrow">GET IN TOUCH</p>
            <h2 id="contact-details-title">We're all ears.</h2>
            <p class="contact-details__intro">Get in touch with our team in the way that works best for you.</p>
            <a class="contact-details__item" href="tel:+919175298148">
                <span class="contact-details__icon"><img src="assets/icons/phone.svg" alt=""></span>
                <span><strong>Call us</strong><span>+91-9175298148</span><small>9:00 AM – 9:00 PM</small></span>
            </a>
            <div class="contact-details__item">
                <span class="contact-details__icon"><img src="assets/icons/map-pin.svg" alt=""></span>
                <span><strong>Our location</strong><span>Amravati, Maharashtra</span></span>
            </div>
            <a class="contact-details__item" href="mailto:manasbapat55@gmail.com">
                <span class="contact-details__icon"><img src="assets/icons/mail.svg" alt=""></span>
                <span><strong>Email us</strong><span>manasbapat55@gmail.com</span></span>
            </a>
            <div class="contact-details__note">Thoughtful gifts start with a conversation <span aria-hidden="true">&#9825;</span></div>
        </aside>

        <div class="contact-panel" id="contact-form">
            <h2>Send us a message</h2>
            <p class="contact-panel__intro">Tell us how we can help and we'll get back to you.</p>
            <?php if ($success) { ?>
                <div class="contact-feedback contact-feedback--success" role="status">Thank you! Your message has been sent.</div>
            <?php } ?>
            <?php if ($errors) { ?>
                <div class="contact-feedback contact-feedback--error" role="alert">
                    <?php foreach ($errors as $error) { ?>
                        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php } ?>
                </div>
            <?php } ?>
            <form method="post" action="contact-us.php#contact-form" class="contact-form">
                <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($_SESSION['form_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="contact-form__field">
                    <label for="contact-name">Your name</label>
                    <input id="contact-name" name="name" autocomplete="name" placeholder="Enter your name" maxlength="100" required value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="contact-form__field">
                    <label for="contact-email">Email address</label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" maxlength="190" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="contact-form__field">
                    <label for="contact-message">How can we help?</label>
                    <textarea id="contact-message" name="message" placeholder="Write your message here..." maxlength="5000" rows="6" required><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <button type="submit">Send message <span aria-hidden="true">&#8594;</span></button>
            </form>
        </div>
    </div>
</section>

<section class="contact-map" aria-labelledby="contact-map-title">
    <div class="contact-map__inner">
        <div class="contact-map__heading">
            <div>
                <p class="contact-page__eyebrow">Find us</p>
                <h2 id="contact-map-title">Our location</h2>
            </div>
        </div>
        <iframe title="Map of Amravati, Maharashtra" src="https://maps.google.com/maps?q=Amravati%2C%20Maharashtra&amp;output=embed" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
</section>

<section class="about-service-strip" aria-label="Store information">
    <div>
        <img src="assets/icons/truck.svg" alt="">
        <h2>Delivery</h2>
        <p><a href="orders-shipping.php">View shipping information</a></p>
    </div>
    <div>
        <img src="assets/icons/heart.svg" alt="">
        <h2>Thoughtful Gifts</h2>
        <p>Gifts for the moments that matter.</p>
    </div>
    <div>
        <img src="assets/icons/lock.svg" alt="">
        <h2>Payments</h2>
        <p>Payment options at checkout.</p>
    </div>
    <div>
        <img src="assets/icons/mail.svg" alt="">
        <h2>Contact Us</h2>
        <p><a href="mailto:manasbapat55@gmail.com">manasbapat55@gmail.com</a><br><a href="tel:+919175298148">+91-9175298148</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
