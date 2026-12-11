self.addEventListener('push', function (event) {
    let payload = {};
    try {
        payload = event.data ? event.data.json() : {};
    } catch (error) {
        payload = {};
    }

    const title = typeof payload.title === 'string' ? payload.title.slice(0, 100) : 'Gift Store';
    const body = typeof payload.body === 'string' ? payload.body.slice(0, 240) : 'There is an update from Gift Store.';
    const destination = typeof payload.url === 'string' ? payload.url : './';
    event.waitUntil(self.registration.showNotification(title, {
        body: body,
        icon: 'assets/logo/gift-store-logo.png',
        data: { url: destination }
    }));
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    let destination = new URL('./', self.registration.scope);
    try {
        const requested = new URL(event.notification.data.url, self.registration.scope);
        if (requested.origin === self.location.origin && requested.href.startsWith(self.registration.scope)) {
            destination = requested;
        }
    } catch (error) {
        // Keep the store homepage as the safe fallback.
    }
    event.waitUntil(clients.openWindow(destination.href));
});
