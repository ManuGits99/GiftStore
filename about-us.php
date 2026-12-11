<?php
$pageTitle = 'About Us | Gift Store';
require __DIR__ . '/includes/header.php';
?>

<section class="about-hero" aria-labelledby="about-title">
    <div class="about-hero__card">
        <p class="about-eyebrow">Say hi</p>
        <h1 id="about-title">Gift Store</h1>
        <p>Thoughtful gifts for the moments<br>that bring us closer.</p>
    </div>
</section>

<section class="about-story">
    <div class="about-story__layout">
    <div class="about-section-heading">
        <p class="about-section-kicker">A little about us</p>
        <h2>Our Story</h2>
        <p class="about-story__lead">Little gifts. Meaningful moments.</p>
    </div>
    <div class="about-story__content">
        <p>At Gift Store, we believe a thoughtful gift can turn a simple moment into a cherished memory. From little surprises to important celebrations, we want to help you find something that feels just right.</p>
        <p>Explore gifts for the people you love and the occasions that matter. Whether you are celebrating a birthday, an anniversary or simply saying thank you, we are here to make choosing a gift a little easier.</p>
        <a class="about-story__link" href="products.php">
            Explore our gifts
            <img src="assets/icons/arrow-right.svg" alt="" aria-hidden="true">
        </a>
    </div>
    </div>
</section>

<section class="about-values">
    <div class="about-section-heading">
        <p class="about-section-kicker">What matters to us</p>
        <h2>Our Values</h2>
        <p class="about-section-intro">The little things that guide everything we do.</p>
    </div>
    <div class="about-values__grid">
        <article class="about-value">
            <span class="about-value__letter">G</span>
            <div class="about-value__copy">
                <h3>Gratitude</h3>
                <p>We appreciate the people and thoughtful moments that make gifting special.</p>
            </div>
        </article>
        <article class="about-value">
            <span class="about-value__letter">C</span>
            <div class="about-value__copy">
                <h3>Customer Care</h3>
                <p>We listen to our customers and aim to make every experience a pleasant one.</p>
            </div>
        </article>
        <article class="about-value">
            <span class="about-value__letter">I</span>
            <div class="about-value__copy">
                <h3>Integrity</h3>
                <p>We believe in being honest, clear and dependable in the way we work.</p>
            </div>
        </article>
        <article class="about-value">
            <span class="about-value__letter">A</span>
            <div class="about-value__copy">
                <h3>Agility</h3>
                <p>We stay open to new ideas and keep improving as our customers' needs change.</p>
            </div>
        </article>
        <article class="about-value">
            <span class="about-value__letter">F</span>
            <div class="about-value__copy">
                <h3>Thoughtful Choices</h3>
                <p>We value thoughtful choices and gifts selected with care.</p>
            </div>
        </article>
        <article class="about-value">
            <span class="about-value__letter">R</span>
            <div class="about-value__copy">
                <h3>Respect</h3>
                <p>We treat our customers, partners and everyone we work with respectfully.</p>
            </div>
        </article>
        <article class="about-value">
            <span class="about-value__letter">T</span>
            <div class="about-value__copy">
                <h3>Trust</h3>
                <p>We believe trust grows through sincere communication and dependable service.</p>
            </div>
        </article>
        <article class="about-value">
            <span class="about-value__letter">T</span>
            <div class="about-value__copy">
                <h3>Tenacity</h3>
                <p>We keep learning and working to make gifting a better experience.</p>
            </div>
        </article>
    </div>
</section>

<section class="about-vision">
    <div class="about-section-heading">
        <p class="about-section-kicker">Looking ahead</p>
        <h2>Our Vision</h2>
        <p class="about-section-intro">Making it easier to share a little joy.</p>
    </div>
    <div class="about-vision__grid">
        <article>
            <div class="about-vision__image about-vision__image--first" role="img" aria-label="A woman holding a gift"></div>
            <p>To make thoughtful gifting simple and joyful for every occasion.</p>
        </article>
        <article>
            <div class="about-vision__image about-vision__image--second" role="img" aria-label="Wrapped gifts"></div>
            <p>To help people discover gifts that create meaningful memories.</p>
        </article>
        <article>
            <div class="about-vision__image about-vision__image--third" role="img" aria-label="A couple opening a gift"></div>
            <p>To build a welcoming place where everyone can find a way to show they care.</p>
        </article>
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
