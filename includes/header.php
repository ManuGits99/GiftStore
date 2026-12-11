<?php
if (is_file(__DIR__ . '/push.local.php')) {
    require_once __DIR__ . '/push.local.php';
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(array(
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ));
    session_start();
}

if (empty($_SESSION['form_token'])) {
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}

$siteBasePath = isset($siteBasePath) ? $siteBasePath : dirname($_SERVER['SCRIPT_NAME']) . '/';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Gift Store - thoughtful gifts for every occasion.">
    <title><?php echo htmlspecialchars(isset($pageTitle) ? $pageTitle : 'Gift Store', ENT_QUOTES, 'UTF-8'); ?></title>
    <base href="<?php echo htmlspecialchars($siteBasePath, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="icon" type="image/png" href="assets/logo/gift-store-logo.png">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <script src="assets/js/main.js" defer></script>
    <script src="assets/js/notifications.js" defer></script>
</head>
<body>
    <header class="gift-header">
        <div class="gift-header__bar">
            <a class="gift-header__logo" href="index.php" aria-label="Gift Store home">
                <img src="assets/logo/gift-store-logo.png" alt="Gift Store">
            </a>

            <button class="gift-header__menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
                <span></span>
                <span></span>
                <span></span>
                <span class="sr-only">Open menu</span>
            </button>

            <nav id="site-navigation" class="gift-header__navigation" aria-label="Main navigation">
                <div class="nav-dropdown nav-dropdown--link">
                    <a class="gift-header__nav-link" href="pages/recipients.php">Recipient</a>
                    <div class="nav-dropdown-menu">
                        <a href="collections/gifts-for-wife.php">Gifts for Wife</a>
                        <a href="collections/gifts-for-husband.php">Gifts for Husband</a>
                        <a href="collections/gifts-for-girlfriend.php">Gifts For Girlfriend</a>
                        <a href="collections/gifts-for-boyfriend.php">Gifts For Boyfriend</a>
                        <a href="collections/couple.php">Gifts For Couple</a>
                    </div>
                </div>

                <div class="nav-dropdown nav-dropdown--link">
                    <a class="gift-header__nav-link" href="collections/occasions.php">Occasions</a>
                    <div class="nav-dropdown-menu">
                        <a href="collections/birthday-gifts.php">Birthday</a>
                        <a href="collections/anniversary-gifts.php">Anniversary</a>
                        <a href="collections/gifts-for-valentine-day.php">Valentine's Day</a>
                        <a href="collections/gifts-for-wedding.php">Wedding</a>
                    </div>
                </div>

                <div class="nav-dropdown nav-dropdown--link">
                    <a class="gift-header__nav-link" href="collections/personalised-gifts.php">Personalised Gifts</a>
                    <div class="nav-dropdown-menu nav-dropdown-menu--nested">
                        <details class="nav-submenu">
                            <summary>Top Picks <img src="assets/icons/chevron-right.svg" alt=""></summary>
                            <div class="nav-submenu-menu">
                                <a href="collections/scrolls.php">Scrolls</a>
                                <a href="collections/engraved-wooden-plaques.php">Engraved</a>
                                <a href="collections/keepsakes.php">Keepsakes</a>
                                <a href="collections/digital-gifts.php">Digital Gifts</a>
                                <a href="collections/poster-frames.php">Photo Frames</a>
                                <a href="collections/edible-photo-personalised-chocolate.php">Photo Chocolates</a>
                                <a href="collections/message-in-a-bottle.php">Message In A Bottle</a>
                                <a href="collections/handmade-sketches-paintings.php">Handmade Sketches Paintings</a>
                                <a href="collections/create-your-own.php">Create Your Own</a>
                            </div>
                        </details>
                        <details class="nav-submenu">
                            <summary>Fun &amp; Creative <img src="assets/icons/chevron-right.svg" alt=""></summary>
                            <div class="nav-submenu-menu">
                                <a href="collections/anime.php">Anime</a>
                                <a href="collections/personalised-cards.php">Cards</a>
                                <a href="collections/teddy-gifts.php">Teddy</a>
                                <a href="collections/caricatures.php">Caricatures</a>
                                <a href="collections/love-messages.php">Love Messages</a>
                                <a href="collections/jigsaw-puzzles.php">Jigsaw Puzzles</a>
                                <a href="collections/magazines-newspapers.php">Magazines &amp; Newspapers</a>
                            </div>
                        </details>
                        <details class="nav-submenu">
                            <summary>Drinkware <img src="assets/icons/chevron-right.svg" alt=""></summary>
                            <div class="nav-submenu-menu">
                                <a href="collections/personalised-beer-mugs.php">Beer Mugs</a>
                                <a href="collections/personalised-coffee-mugs.php">Coffee Mugs</a>
                            </div>
                        </details>
                        <details class="nav-submenu">
                            <summary>Stationery <img src="assets/icons/chevron-right.svg" alt=""></summary>
                            <div class="nav-submenu-menu">
                                <a href="collections/books.php">Books</a>
                                <a href="collections/notebooks.php">Notebooks</a>
                                <a href="collections/personalised-calendars.php">Calendars</a>
                                <a href="collections/personalised-keychains.php">Key Chains</a>
                                <a href="collections/personalised-wallets-diaries.php">Personalised Wallets &amp; Diaries</a>
                            </div>
                        </details>
                        <details class="nav-submenu">
                            <summary>Home &amp; Living <img src="assets/icons/chevron-right.svg" alt=""></summary>
                            <div class="nav-submenu-menu">
                                <a href="collections/personalised-lamps.php">Lamps</a>
                                <a href="collections/personalised-clocks.php">Clocks</a>
                                <a href="collections/personalised-cushion.php">Cushions</a>
                                <a href="collections/personalised-coasters.php">Coasters</a>
                                <a href="collections/personalised-name-plates.php">Name Plates</a>
                                <a href="collections/personalised-fridge-magnets.php">Fridge Magnets</a>
                            </div>
                        </details>
                    </div>
                </div>

                <div class="nav-dropdown nav-dropdown--link">
                    <a class="gift-header__nav-link" href="collections.php">Gift By Type</a>
                    <div class="nav-dropdown-menu">
                        <a href="collections/experiential-gifts.php">Experiential Gifts</a>
                        <a href="collections/hatke-gifts.php">Hatke Gifts</a>
                        <a href="collections/love-romance.php">Love &amp; Romance</a>
                        <a href="collections/naughty-gifts.php">Naughty Gifts</a>
                        <a href="collections/soft-toys.php">Soft Toys</a>
                        <a href="collections/perfumes.php">Perfumes</a>
                    </div>
                </div>

                <div class="nav-dropdown nav-dropdown--link">
                    <a class="gift-header__nav-link" href="collections/corporate-gifts.php">Corporate Gifting</a>
                    <div class="nav-dropdown-menu">
                        <a href="collections/employee-gift-items.php">Employee Gift Items</a>
                        <a href="collections/corporate-event-gifts.php">Corporate Event Gifts</a>
                    </div>
                </div>
            </nav>

            <div class="gift-header__actions">
                <button class="notification-menu-toggle" type="button" aria-label="Notification settings" aria-expanded="false" aria-controls="notification-menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
                </button>
                <a href="track-your-order.php" aria-label="Track your order">
                    <img src="assets/icons/truck.svg" alt="">
                </a>
                <button class="search-toggle" type="button" aria-label="Search products" aria-expanded="false" aria-controls="header-search">
                    <img src="assets/icons/search.svg" alt="">
                </button>
                <a href="<?php echo !empty($_SESSION['user_id']) ? 'account.php' : 'login.php'; ?>" aria-label="My account"<?php if (in_array(basename($_SERVER['SCRIPT_NAME']), array('login.php', 'signup.php', 'account.php'), true)) { echo ' aria-current="page"'; } ?>>
                    <img src="assets/icons/user-round.svg" alt="">
                </a>
                <button class="gift-header__cart" type="button" aria-label="Shopping cart" aria-expanded="false" aria-controls="cart-drawer">
                    <img src="assets/icons/shopping-cart.svg" alt="">
                    <span>0</span>
                </button>
            </div>
            <div class="notification-menu" id="notification-menu" hidden>
                <h2>Notifications</h2>
                <p class="notification-menu__description">Get updates about new products and offers.</p>
                <p class="notification-menu__state" role="status">Checking notification settings...</p>
                <button class="notification-menu__enable" type="button" hidden>Turn on notifications</button>
                <button class="store-footer__push-off notification-menu__disable" type="button" hidden>Turn off notifications</button>
                <span class="store-footer__push-status" role="status"></span>
            </div>
        </div>

    </header>

    <dialog id="header-search" class="search-drawer" aria-label="Search gifts">
        <div class="search-drawer__header">
            <form class="search-drawer__form" action="products.php" method="get" role="search">
                <button type="submit" aria-label="Search">
                    <img src="assets/icons/search.svg" alt="">
                </button>
                <label class="sr-only" for="search-products">Search products</label>
                <input id="search-products" name="q" type="search" placeholder="What are you looking for?" autocomplete="off">
            </form>
            <button class="search-drawer__close" type="button" aria-label="Close search">
                <img src="assets/icons/x.svg" alt="">
            </button>
        </div>

        <div class="search-drawer__content">
            <section>
                <h2>Recipient</h2>
                <a href="collections/gifts-for-wife.php">Gifts for Wife</a>
                <a href="collections/gifts-for-husband.php">Gifts for Husband</a>
                <a href="collections/gifts-for-girlfriend.php">Gifts For Girlfriend</a>
                <a href="collections/gifts-for-boyfriend.php">Gifts For Boyfriend</a>
                <a href="collections/couple.php">Gifts For Couple</a>
            </section>
            <section>
                <h2>Occasions</h2>
                <a href="collections/birthday-gifts.php">Birthday</a>
                <a href="collections/anniversary-gifts.php">Anniversary</a>
                <a href="collections/gifts-for-valentine-day.php">Valentine's Day</a>
                <a href="collections/gifts-for-wedding.php">Wedding</a>
            </section>
            <section>
                <h2>Personalised Gifts</h2>
                <a href="collections/personalised-gifts.php">Top Picks</a>
                <a href="collections/personalised-gifts.php">Fun &amp; Creative</a>
                <a href="collections/personalised-gifts.php">Drinkware</a>
                <a href="collections/personalised-gifts.php">Stationery</a>
                <a href="collections/personalised-gifts.php">Home &amp; Living</a>
            </section>
            <section>
                <h2>Gift By Type</h2>
                <a href="collections/experiential-gifts.php">Experiential Gifts</a>
                <a href="collections/hatke-gifts.php">Hatke Gifts</a>
                <a href="collections/love-romance.php">Love &amp; Romance</a>
                <a href="collections/naughty-gifts.php">Naughty Gifts</a>
                <a href="collections/soft-toys.php">Soft Toys</a>
                <a href="collections/perfumes.php">Perfumes</a>
            </section>
            <section>
                <h2>Corporate Gifting</h2>
                <a href="collections/employee-gift-items.php">Employee Gift Items</a>
                <a href="collections/corporate-event-gifts.php">Corporate Event Gifts</a>
            </section>
        </div>
    </dialog>

    <dialog id="cart-drawer" class="search-drawer cart-drawer" aria-labelledby="cart-drawer-title">
        <div class="search-drawer__header cart-drawer__header">
            <div class="cart-drawer__title">
                <img src="assets/icons/shopping-cart.svg" alt="">
                <h2 id="cart-drawer-title">Cart</h2>
            </div>
            <button class="search-drawer__close cart-drawer__close" type="button" aria-label="Close cart">
                <img src="assets/icons/x.svg" alt="">
            </button>
        </div>
        <div class="cart-drawer__content">
            <p>Your cart is empty</p>
            <a href="products.php">Start shopping</a>
        </div>
    </dialog>
    <?php
    $pushPublicKey = getenv('GIFTSTORE_VAPID_PUBLIC_KEY') ?: '';
    if (preg_match('/\A[A-Za-z0-9_-]{87}\z/', $pushPublicKey)) {
    ?>
        <aside class="notification-prompt" id="notification-prompt" aria-labelledby="notification-title" data-public-key="<?php echo htmlspecialchars($pushPublicKey, ENT_QUOTES, 'UTF-8'); ?>" data-token="<?php echo htmlspecialchars($_SESSION['form_token'], ENT_QUOTES, 'UTF-8'); ?>" hidden>
            <div class="notification-prompt__intro">
                <img src="assets/logo/gift-store-logo.png" alt="">
                <div>
                    <h2 id="notification-title">Stay Updated!</h2>
                    <p>Get notified about new products and exclusive deals.</p>
                </div>
            </div>
            <p class="notification-prompt__status" role="status"></p>
            <div class="notification-prompt__actions">
                <button class="notification-prompt__later" type="button">Maybe Later</button>
                <button class="notification-prompt__allow" type="button">Allow Notifications</button>
            </div>
        </aside>
    <?php } ?>
    <main>
