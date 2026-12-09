<?php

return [
    // New merchant accounts receive this trial automatically once at creation.
    'trial' => [
        'enabled' => true,
        'days' => 3,
        'name' => '3 Days Free Trial',
    ],

    'plans' => [
        'monthly' => [
            'name' => '1 Month',
            'months' => 1,
            'price' => 199,
            'description' => 'A simple way to get started.',
            'badge' => null,
        ],
        'quarterly' => [
            'name' => '3 Months',
            'months' => 3,
            'price' => 499,
            'description' => 'Three months of uninterrupted access.',
            'badge' => 'POPULAR',
        ],
        'half_yearly' => [
            'name' => '6 Months',
            'months' => 6,
            'price' => 999,
            'description' => 'A longer plan for growing businesses.',
            'badge' => null,
        ],
        'yearly' => [
            'name' => '12 Months',
            'months' => 12,
            'price' => 1599,
            'description' => 'Best value for long-term use.',
            'badge' => 'BEST VALUE',
        ],
    ],
];
