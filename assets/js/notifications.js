document.addEventListener('DOMContentLoaded', function () {
    const prompt = document.querySelector('#notification-prompt');
    const menu = document.querySelector('#notification-menu');
    const menuToggle = document.querySelector('.notification-menu-toggle');
    const menuState = document.querySelector('.notification-menu__state');
    const menuEnable = document.querySelector('.notification-menu__enable');
    const menuDisable = document.querySelector('.notification-menu__disable');

    if (menu && menuToggle) {
        menuToggle.addEventListener('click', function () {
            menu.hidden = !menu.hidden;
            menuToggle.setAttribute('aria-expanded', String(!menu.hidden));
        });
        document.addEventListener('click', function (event) {
            if (!menu.hidden && !menu.contains(event.target) && !menuToggle.contains(event.target)) {
                menu.hidden = true;
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !menu.hidden) {
                menu.hidden = true;
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.focus();
            }
        });
    }
    if (!prompt || !window.isSecureContext || !('serviceWorker' in navigator) ||
        !('PushManager' in window) || !('Notification' in window)) {
        if (menuState) menuState.textContent = 'Notifications are unavailable on this browser or site.';
        return;
    }

    const laterButton = prompt.querySelector('.notification-prompt__later');
    const allowButton = prompt.querySelector('.notification-prompt__allow');
    const status = prompt.querySelector('.notification-prompt__status');
    const turnOffButton = document.querySelector('.store-footer__push-off');
    const turnOffStatus = document.querySelector('.store-footer__push-status');
    const storagePrefix = 'giftstore_push_' + window.location.pathname.replace(/[^/]*$/, '');

    async function refreshMenu() {
        if (!menuState || !menuEnable || !menuDisable) return;
        if (Notification.permission === 'denied') {
            menuState.textContent = 'Notifications are blocked. Allow them in your browser site settings.';
            menuEnable.hidden = true;
            menuDisable.hidden = true;
            return;
        }
        try {
            const registration = await navigator.serviceWorker.getRegistration();
            const subscription = registration ? await registration.pushManager.getSubscription() : null;
            const enabled = Notification.permission === 'granted' && !!subscription && readPreference('subscribed') === 'yes';
            menuState.textContent = enabled ? 'Notifications are on for this browser.' : 'Notifications are off for this browser.';
            menuEnable.hidden = enabled;
            menuDisable.hidden = !enabled;
        } catch (error) {
            menuState.textContent = 'Could not check notification settings. Please try again.';
            menuEnable.hidden = true;
            menuDisable.hidden = true;
        }
    }

    if (menuEnable) {
        menuEnable.addEventListener('click', function () {
            menu.hidden = true;
            menuToggle.setAttribute('aria-expanded', 'false');
            status.textContent = '';
            prompt.hidden = false;
            allowButton.focus();
        });
    }
    refreshMenu();

    function readPreference(name) {
        try {
            return localStorage.getItem(storagePrefix + name);
        } catch (error) {
            return null;
        }
    }

    function savePreference(name, value) {
        try {
            localStorage.setItem(storagePrefix + name, value);
        } catch (error) {
            // The prompt still works when browser storage is unavailable.
        }
    }

    function decodeKey(value) {
        const padded = value + '='.repeat((4 - value.length % 4) % 4);
        const decoded = atob(padded.replace(/-/g, '+').replace(/_/g, '/'));
        return Uint8Array.from(decoded, function (character) {
            return character.charCodeAt(0);
        });
    }

    const dismissedUntil = Number(readPreference('dismissed_until') || 0);
    if (Notification.permission !== 'denied' && (readPreference('subscribed') !== 'yes' || Notification.permission === 'default') && Date.now() >= dismissedUntil) {
        window.setTimeout(function () {
            prompt.hidden = false;
        }, 3000);
    }

    laterButton.addEventListener('click', function () {
        savePreference('dismissed_until', String(Date.now() + 7 * 24 * 60 * 60 * 1000));
        prompt.hidden = true;
    });

    allowButton.addEventListener('click', async function () {
        allowButton.disabled = true;
        status.textContent = '';
        try {
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                status.textContent = permission === 'denied'
                    ? 'Notifications are blocked in your browser settings.'
                    : 'Notification permission was not granted.';
                return;
            }

            const registration = await navigator.serviceWorker.register('service-worker.js');
            await navigator.serviceWorker.ready;
            let subscription = await registration.pushManager.getSubscription();
            if (!subscription) {
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: decodeKey(prompt.dataset.publicKey)
                });
            }

            const response = await fetch('push-subscription.php', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': prompt.dataset.token
                },
                body: JSON.stringify(subscription)
            });
            if (!response.ok) throw new Error('Subscription could not be saved.');
            savePreference('subscribed', 'yes');
            refreshMenu();
            status.textContent = 'Notifications are enabled.';
            window.setTimeout(function () {
                prompt.hidden = true;
            }, 1800);
        } catch (error) {
            status.textContent = 'Could not enable notifications. Please try again later.';
        } finally {
            allowButton.disabled = false;
            refreshMenu();
        }
    });

    if (turnOffButton && turnOffStatus) {
        turnOffButton.addEventListener('click', async function () {
            turnOffButton.disabled = true;
            try {
                const registration = await navigator.serviceWorker.getRegistration();
                const subscription = registration ? await registration.pushManager.getSubscription() : null;
                if (subscription) {
                    const response = await fetch('push-subscription.php', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': prompt.dataset.token
                        },
                        body: JSON.stringify({ action: 'unsubscribe', endpoint: subscription.endpoint })
                    });
                    if (!response.ok) throw new Error('Could not remove subscription.');
                    await subscription.unsubscribe();
                }
                savePreference('subscribed', 'no');
                savePreference('dismissed_until', String(Date.now() + 7 * 24 * 60 * 60 * 1000));
                prompt.hidden = true;
                turnOffStatus.textContent = 'Notifications are off for this browser.';
                refreshMenu();
            } catch (error) {
                turnOffStatus.textContent = 'Could not turn off notifications. Please try again.';
            } finally {
                turnOffButton.disabled = false;
            }
        });
    }
});
