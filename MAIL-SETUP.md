# Mail and newsletter setup

1. Import `database/giftstore.sql` into your existing MySQL database. It creates the newsletter, account and password reset tables if they do not already exist.
2. Configure the database and SMTP `GIFTSTORE_*` environment variables listed in `.env.example` in your hosting environment. The example file is documentation; PHP does not automatically load it.
3. Set `GIFTSTORE_MAIL_FROM` to an address permitted by your SMTP provider and `GIFTSTORE_MAIL_TO` to the inbox that should receive enquiries and subscriber notifications. Never commit real passwords or credentials to the public repository.
4. Test the contact form and newsletter using a real mailbox. Newsletter signups are stored in MySQL; a separate notification email is attempted for new subscriptions. SMTP failure does not undo a saved subscription.

PHPMailer is included under `vendor/phpmailer` with its license. Contact and newsletter pages require PHP's PDO MySQL and OpenSSL extensions. Actual delivery depends on the hosting SMTP configuration.

## Customer accounts and Google sign-in

Import the updated `database/giftstore.sql` to create the users and login-attempt tables. Configure the database environment variables listed in `.env.example`. Google sign-in additionally needs PHP cURL and a Google Cloud OAuth web client. Set `GIFTSTORE_GOOGLE_CLIENT_ID`, `GIFTSTORE_GOOGLE_CLIENT_SECRET`, and `GIFTSTORE_GOOGLE_REDIRECT_URI` in the hosting environment; register the exact HTTPS callback URL ending in `/google-callback.php` in Google Cloud. Do not commit credentials.

Google signup creates a new account. Google login accepts only an account previously registered with that Google identity; it does not automatically link existing email/password accounts. Existing accounts need their original sign-in method. The sample environment file is not loaded automatically.

## Password reset

Set `GIFTSTORE_BASE_URL` to the site's exact HTTPS URL, including any subdirectory and without a trailing slash. Import the updated SQL file to add the password reset tables. SMTP must be configured and able to send to customer email addresses. Links expire after 30 minutes and can be used once. Google-only accounts must continue to use Google sign-in. Password reset does not currently sign out other existing sessions.

## Products

Import the updated SQL file to add `product_categories` and `products`. Product listing uses active database records and local image paths such as `assets/images/example.webp`; no example products are inserted. Product entry, detail pages and checkout are not yet implemented.

## Browser push notifications

Import the updated SQL file for `push_subscriptions`, and configure the existing `GIFTSTORE_DB_*` variables. The Web Push library requires PHP 8.3 or newer, plus cURL, OpenSSL, mbstring and PDO MySQL. Dependencies are installed in `vendor`; if needed, install them with `composer install --no-dev` on a compatible host.

Use HTTPS (localhost is allowed by browsers for development). Run `php tools/push-keys.php` in a private terminal to create one VAPID key pair. Configure `GIFTSTORE_VAPID_PUBLIC_KEY`, `GIFTSTORE_VAPID_PRIVATE_KEY`, and `GIFTSTORE_VAPID_SUBJECT` as hosting environment variables. Keep the private key outside the public web root and never commit it. Keep the same key pair for existing subscribers. `.env.example` is not automatically loaded. The opt-in box appears only when the public key is configured and the browser supports push.

On this Windows development machine, PHP's ZIP and mbstring DLLs exist but are not enabled by default, and OpenSSL's default config path is missing. For a private local key-generation terminal, set `OPENSSL_CONF` to `D:\Programs\PHP\extras\ssl\openssl.cnf` and run `php -d extension=mbstring tools/push-keys.php`. Enable PDO MySQL and mbstring in the PHP server configuration before testing the website; temporary CLI flags do not configure the web server.

The visitor must choose Allow and approve the browser permission. Maybe Later hides the prompt for seven days; the footer has a Turn off notifications option for the current browser. Test from an HTTPS site with a real browser and subscription. Browser permission alone does not trigger messages: to send a general update to all opted-in subscriptions, an authorized operator can run:

    php tools/send-push.php "Gift Store" "New gifts are here" products.php

This command sends a broadcast and must not be used for private order details. Order-specific notifications, product events and an admin sender are not yet connected; these require order ownership and event handling. Remove expired subscriptions when the sender reports them. Social/mobile browser support varies by device; iOS web push requires an installed Home Screen web app.
