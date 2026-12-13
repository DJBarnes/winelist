<?php

return [
    /*
     * The password DatabaseSeeder gives the demo user (admin). Used whenever
     * the database is filled or reset.
     */
    'demo_password' => env('WINELIST_DEMO_PASSWORD', 'password'),

    /*
     * Reset the database to the starting data every night at 3:00, for a
     * public demo where anyone can log in. See routes/console.php.
     */
    'nightly_reset' => (bool) env('WINELIST_NIGHTLY_RESET', false),
];
