<?php

return [
    'online_payment_reservation_minutes' => (int) env(
        'ONLINE_PAYMENT_RESERVATION_MINUTES',
        15
    ),
    'customer_order_cancellation_minutes' => (int) env(
        'CUSTOMER_ORDER_CANCELLATION_MINUTES',
        30
    ),
];
