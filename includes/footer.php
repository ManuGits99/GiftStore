    </main>

    <footer class="store-footer">
        <div class="store-footer__grid">
            <div class="store-footer__column">
                <h2>Information</h2>
                <a href="blog.php">Blog</a>
                <a href="about-us.php">About Us</a>
                <a href="privacy-policy.php">Privacy Policy</a>
                <a href="orders-shipping.php">Orders &amp; Shipping</a>
                <a href="refund-return.php">Refund &amp; Return</a>
                <a href="miscellaneous-faq.php">Miscellaneous FAQs</a>
                <a href="faq.php">FAQ</a>
            </div>

            <div class="store-footer__column">
                <h2>Helpful Links</h2>
                <a href="track-your-order.php">Track Your Order</a>
                <a href="become-our-vendor.php">Become Our Vendor</a>
                <a href="corporate-gifting.php">Corporate Gifting</a>
                <a href="contact-us.php">Contact Us</a>
                <a href="refund-policy.php">Refund Policy</a>
                <a href="terms-service.php">Terms of Service</a>
            </div>

            <div id="newsletter" class="store-footer__newsletter">
                <h2>Newsletter</h2>
                <p>Get gift ideas and the latest offers delivered to your inbox.</p>
                <?php if (!empty($_SESSION['newsletter_message'])) { ?>
                    <p class="store-footer__message" role="status"><?php echo htmlspecialchars($_SESSION['newsletter_message'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php unset($_SESSION['newsletter_message']); ?>
                <?php } ?>
                <form class="store-footer__form" action="newsletter.php" method="post">
                    <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($_SESSION['form_token'], ENT_QUOTES, 'UTF-8'); ?>">
                    <label class="sr-only" for="newsletter-email">Your email address</label>
                    <input id="newsletter-email" name="email" type="email" placeholder="Your e-mail" maxlength="190" required>
                    <button type="submit" aria-label="Subscribe to newsletter">
                        <img src="assets/icons/arrow-right.svg" alt="">
                    </button>
                </form>
            </div>

            <div class="store-footer__contact">
                <h2>Contact Us</h2>
                <p>
                    </b> <b>Dedicated Help Center<br></b>
                    Call Us: <a href="tel:+919175298148">+91-9175298148</a><br>
                    (9:00AM - 9:00PM)<br>
                    Email Us at: <a href="mailto:manasbapat55@gmail.com">manasbapat55@gmail.com</a>
                </p>
            </div>

            <div class="store-footer__social">
                <h2>Follow Us</h2>
                <div class="store-footer__social-icons" aria-label="Social media">
                    <a class="store-footer__social-icon" href="https://www.facebook.com/manas.bapat.31/" aria-label="Facebook">
                        <img src="assets/icons/social-facebook.svg" alt="">
                    </a>
                    <a class="store-footer__social-icon" href="https://x.com/Manas_07_msd" aria-label="Twitter / X">
                        <img src="assets/icons/social-x.svg" alt="">
                    </a>
                    <a class="store-footer__social-icon" href="https://www.instagram.com/manas_07_msd/" aria-label="Instagram">
                        <img src="assets/icons/social-instagram.svg" alt="">
                    </a>
                    <a class="store-footer__social-icon" href="https://www.youtube.com/@manasinfinity" aria-label="YouTube">
                        <img src="assets/icons/social-youtube.svg" alt="">
                    </a>
                    <a class="store-footer__social-icon" href="https://www.linkedin.com/in/manas-bapat-5a26b92a0" aria-label="LinkedIn">
                        <img src="assets/icons/social-linkedin.svg" alt="">
                    </a>
                </div>
            </div>
        </div>

        <div class="store-footer__bottom">
            <p class="store-footer__copyright">
                &copy; <?php echo date('Y'); ?> Gift Store. All rights reserved.
                Designed & Developed by <b>IG Productions.</b>
            </p>

            <div class="store-footer__map">
                <iframe
                    title="Map of Amravati, Maharashtra"
                    src="https://maps.google.com/maps?q=Amravati%2C%20Maharashtra%2C%20India&amp;z=12&amp;output=embed"
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </footer>

    <a class="floating-button floating-button--whatsapp" href="https://wa.me/919175298148" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp">
        <img src="assets/icons/whatsapp.svg" alt="">
    </a>

    <button class="floating-button floating-button--top" type="button" aria-label="Scroll to top">
        <img src="assets/icons/arrow-up.svg" alt="">
    </button>
</body>
</html>
