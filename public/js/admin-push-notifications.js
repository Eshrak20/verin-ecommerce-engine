import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.6.0/firebase-app.js';
import { getMessaging, getToken, isSupported } from 'https://www.gstatic.com/firebasejs/11.6.0/firebase-messaging.js';

const button = document.getElementById('admin-push-notifications-button');

if (button) {
    button.addEventListener('click', async () => {
        button.disabled = true;

        try {
            if (!window.isSecureContext || !('Notification' in window)) {
                throw new Error('Open the admin panel over HTTPS or localhost in a browser that supports notifications.');
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                throw new Error('Allow notifications for this site in your browser settings, then try again.');
            }

            if (!(await isSupported())) {
                throw new Error('This browser does not support web push notifications.');
            }

            const configResponse = await fetch('/api/v1/notifications/firebase-config');
            const configPayload = await configResponse.json();
            const config = configPayload.data;

            if (!config?.enabled || !config.vapid_public_key) {
                throw new Error('Firebase push notifications are not configured yet.');
            }

            const serviceWorker = await navigator.serviceWorker.register('/sw.js');
            const messaging = getMessaging(initializeApp({
                apiKey: config.api_key,
                authDomain: config.auth_domain,
                projectId: config.project_id,
                storageBucket: config.storage_bucket,
                messagingSenderId: config.messaging_sender_id,
                appId: config.app_id,
            }));

            const token = await getToken(messaging, {
                vapidKey: config.vapid_public_key,
                serviceWorkerRegistration: serviceWorker,
            });

            if (!token) {
                throw new Error('Firebase did not return a device token.');
            }

            const registrationResponse = await fetch('/admin/push-subscriptions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({
                    provider: 'firebase',
                    token,
                    device_id: `${navigator.userAgent}-${screen.width}x${screen.height}`,
                    platform: 'admin-pwa',
                }),
            });

            if (!registrationResponse.ok) {
                throw new Error('The device token could not be registered with the admin panel.');
            }

            button.title = 'Mobile notifications enabled';
            document.getElementById('admin-push-status').textContent = 'Notifications enabled on this device.';
        } catch (error) {
            console.error('Unable to enable admin push notifications', error);
            document.getElementById('admin-push-status').textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });
}
