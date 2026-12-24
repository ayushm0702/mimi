<?php
/* Database settings. Defaults match a fresh XAMPP install.
   For web hosting, create config/config.local.php (ignored by Git) that
   defines the same constants with your host's values. */
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}
defined('DB_HOST') || define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
defined('DB_NAME') || define('DB_NAME', getenv('DB_NAME') ?: 'bluehorizon');
defined('DB_USER') || define('DB_USER', getenv('DB_USER') ?: 'root');
defined('DB_PASS') || define('DB_PASS', getenv('DB_PASS') ?: '');

/* Add-on prices in rupees (fictional sample values) */
define('ADDONS', [
    'insurance' => ['label' => 'Marine cargo insurance', 'type' => 'percent', 'value' => 1.5],
    'customs'   => ['label' => 'Customs clearance',      'type' => 'flat',    'value' => 8500],
    'delivery'  => ['label' => 'Door-to-door delivery',  'type' => 'flat',    'value' => 14000],
    'warehouse' => ['label' => 'Warehousing (7 days)',   'type' => 'flat',    'value' => 6000],
    'dangerous' => ['label' => 'Dangerous goods handling', 'type' => 'percent', 'value' => 25],
]);
define('GST_PERCENT', 5);
define('STATUSES', ['Booked', 'Picked Up', 'At Origin Port', 'In Transit', 'At Destination Port', 'Delivered']);
