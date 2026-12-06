self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', event => event.waitUntil(self.clients.claim()));

self.addEventListener('push', event => {
  if (!event.data) return;

  const payload = event.data.json();
  const notification = payload.notification || {};
  event.waitUntil(self.registration.showNotification(notification.title || 'VELTRIX', {
    body: notification.body || '',
    icon: '/logo/veltrix-icon.svg',
    data: payload.data || {},
  }));
});

self.addEventListener('notificationclick', event => {
  event.notification.close();
  const targetUrl = event.notification?.data?.url || '/admin';
  event.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(clients => {
    const client = clients.find(item => item.url.includes('/admin')) || clients[0];
    if (client) {
      return client.navigate(targetUrl).then(() => client.focus());
    }

    return self.clients.openWindow(targetUrl);
  }));
});
