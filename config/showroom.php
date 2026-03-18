<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Showroom Application Settings
    |--------------------------------------------------------------------------
    */

    'name'           => env('APP_NAME', 'Utensils Showroom'),
    'currency'       => '₹',
    'currency_code'  => 'INR',
    'timezone'       => 'Asia/Kolkata',

    /*
    | GST Rates available
    */
    'gst_rates' => [0, 5, 12, 18, 28],

    /*
    | Product Units
    */
    'units' => ['pcs', 'kg', 'gram', 'set', 'dozen', 'pair', 'litre', 'box', 'pack', 'roll'],

    /*
    | Invoice Prefixes
    */
    'invoice_prefix'  => env('INVOICE_PREFIX', 'INV'),
    'purchase_prefix' => env('PURCHASE_PREFIX', 'PUR'),

    /*
    | Low Stock default threshold
    */
    'low_stock_default' => 10,

    /*
    | Payment Methods
    */
    'payment_methods' => ['cash', 'card', 'upi', 'bank', 'cheque', 'credit'],

    /*
    | Customer Types
    */
    'customer_types' => ['retail', 'wholesale', 'vip'],

    /*
    | Roles & Default Permissions
    */
    'default_permissions' => [
        'admin'   => ['*'],
        'manager' => [
            'dashboard.view',
            'products.*', 'categories.*', 'brands.*',
            'suppliers.*', 'customers.*',
            'purchases.*', 'sales.*',
            'inventory.*', 'reports.*',
        ],
        'cashier' => [
            'dashboard.view',
            'sales.pos', 'sales.create', 'sales.view',
            'customers.view', 'customers.create',
            'products.view',
        ],
        'staff' => [
            'products.view',
            'inventory.view',
        ],
    ],

    /*
    | Report export formats
    */
    'export_formats' => ['excel', 'pdf', 'csv'],

    /*
    | Backup settings
    */
    'backup' => [
        'enabled'   => true,
        'frequency' => 'daily',   // daily, weekly
        'keep_days' => 30,
    ],
];
