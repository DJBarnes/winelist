<?php

return [
    /*
     * The password DatabaseSeeder gives the demo user (admin). Used whenever
     * the database is filled or reset.
     */
    'demo_password' => env('WINELIST_DEMO_PASSWORD', 'password'),

    /*
     * Reset the database to the starting data every night (at reset_time), for a
     * public demo where anyone can log in. See routes/console.php.
     */
    'nightly_reset' => (bool) env('WINELIST_NIGHTLY_RESET', false),

    /*
     * When the nightly reset runs (24-hour HH:MM, in the app's time zone).
     */
    'reset_time' => env('WINELIST_RESET_TIME', '03:00'),
];
