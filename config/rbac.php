<?php

return [
    'guard' => env('RBAC_GUARD', 'web'),
    'super_admin_role' => env('RBAC_SUPER_ADMIN_ROLE', 'Super Admin'),

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL', 'eshrakg62@gmail.com'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],

    'default_roles' => [
        'Super Admin',
        'Admin',
        'Customer',
    ],

    'filament_resource_route_prefix' => 'filament.admin.resources.',

    'managed_route_name_prefixes' => [
        'admin.api.',
    ],

    'resource_actions' => [
        'index' => 'view',
        'show' => 'view',
        'store' => 'create',
        'update' => 'edit',
        'destroy' => 'delete',
    ],

    'manual_permissions' => [
        'product_reviews.view',
        'product_reviews.approve',
        'product_reviews.delete',
        'admin.access',
        'advertisement_popups.view',
        'advertisement_popups.create',
        'advertisement_popups.edit',
        'advertisement_popups.delete',
        'banners.view',
        'banners.create',
        'banners.edit',
        'banners.delete',
        'brands.view',
        'brands.create',
        'brands.edit',
        'brands.delete',
        'categories.view',
        'categories.create',
        'categories.edit',
        'categories.delete',
        'footers.view',
        'footers.create',
        'footers.edit',
        'footers.delete',
        'roles.view',
        'roles.create',
        'roles.edit',
        'roles.delete',
        'settings.view',
        'settings.create',
        'settings.edit',
        'settings.delete',
        'sub_categories.view',
        'sub_categories.create',
        'sub_categories.edit',
        'sub_categories.delete',
        'units.view',
        'units.create',
        'units.edit',
        'units.delete',
        'users.view',
        'users.create',
        'users.edit',
        'users.delete',
        'users.assign_roles',
        'stock_adjustments.approve',
        'integration_settings.edit',
        'payments.verify_manual',
        'orders.send_customer_email',
    ],

    'route_permissions' => [
        // 'admin.api.orders.approve' => 'orders.approve',
    ],

    'excluded_route_names' => [
        'filament.*',
        'sanctum.*',
        'generated::*',
    ],
];
