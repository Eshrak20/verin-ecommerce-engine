import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.6.0/firebase-app.js';
import { getMessaging, getToken, isSupported, onMessage } from 'https://www.gstatic.com/firebasejs/11.6.0/firebase-messaging.js';

const button = document.getElementById('admin-push-notifications-button');

if (button) {
    button.addEventListener('click', async () => {
        button.disabled = true;

        try {
            if (!('Notification' in window) || !(await isSupported())) {
                throw new Error('This browser does not support web push notifications.');
            }

            const configResponse = await fetch('/api/v1/notifications/firebase-config');
            const configPayload = await configResponse.json();
            const config = configPayload.data;

            if (!config?.enabled || !config.vapid_public_key) {
                throw new Error('Firebase push notifications are not configured yet.');
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                throw new Error('Notification permission was not granted.');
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

            onMessage(messaging, payload => {
                const notification = payload.notification || {};
                const notificationData = payload.data || {};

                if (Notification.permission === 'granted') {
                    new Notification(notification.title || 'VELTRIX', {
                        body: notification.body || '',
                        icon: '/logo/veltrix-icon.svg',
                        data: notificationData,
                    });
                }
            });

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
            window.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Mobile notifications enabled.' } }));
        } catch (error) {
            console.error('Unable to enable admin push notifications', error);
            window.dispatchEvent(new CustomEvent('notify', { detail: { message: error.message } }));
        } finally {
            button.disabled = false;
        }
    });
}
