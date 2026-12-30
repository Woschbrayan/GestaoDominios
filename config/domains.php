<?php

return [

    // Visitors can create an account. Every account sees and edits all domains.
    'allow_registration' => (bool) env('ALLOW_REGISTRATION', false),

    // A domain is "expiring" when it ends within this many days.
    'expiring_within_days' => 30,

    // Days before the expiration on which administrators receive an email.
    'reminder_days' => array_map('intval', array_filter(explode(',', env('REMINDER_DAYS', '30,7,1,0')), 'is_numeric')),

];
