<?php

return [
    // Google OAuth credentials are stored in the server's .env file.
    'client_id' => env('GOOGLE_GMAIL_CLIENT_ID', ''),
    'client_secret' => env('GOOGLE_GMAIL_CLIENT_SECRET', ''),
    'scope' => 'https://www.googleapis.com/auth/gmail.readonly',

    // The paired device must also have Safe Auto Verify enabled.
    'auto_verify_enabled' => filter_var(
        env('GOOGLE_GMAIL_AUTO_VERIFY_ENABLED', false),
        FILTER_VALIDATE_BOOL
    ),

    // Use the timezone in which orders.created_at is stored.
    // Leaving this unset preserves the mailbox reader's default behavior.
    'order_storage_timezone' => env('GOOGLE_GMAIL_ORDER_STORAGE_TIMEZONE'),

    // Match eligible LIVE Any UPI orders within this time window.
    'match_window_minutes_before' => (int) env('GOOGLE_GMAIL_MATCH_WINDOW_BEFORE_MINUTES', 30),
    'match_window_minutes_after' => (int) env('GOOGLE_GMAIL_MATCH_WINDOW_AFTER_MINUTES', 2),
];