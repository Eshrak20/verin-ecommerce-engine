/* The frontend registers this worker and uses Firebase Messaging when configured. */
importScripts('https://www.gstatic.com/firebasejs/11.6.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/11.6.0/firebase-messaging-compat.js');

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', event => event.waitUntil(self.clients.claim()));

fetch('/api/v1/notifications/firebase-config')
  .then(response => response.json())
  .then(payload => {
    const config = payload.data;
    if (!config?.enabled) return;

    firebase.initializeApp({
      apiKey: config.api_key,
      authDomain: config.auth_domain,
      projectId: config.project_id,
      storageBucket: config.storage_bucket,
      messagingSenderId: config.messaging_sender_id,
      appId: config.app_id,
    });

    firebase.messaging().onBackgroundMessage(payload => {
      const notification = payload.notification || {};
      self.registration.showNotification(notification.title || 'VELTRIX', {
        body: notification.body || '',
        icon: '/logo/veltrix-icon.svg',
        data: payload.data || {},
      });
    });
  })
  .catch(() => undefined);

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
