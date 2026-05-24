<?php
/**
 * Database configuration.
 * Update these constants to match your local MySQL setup (XAMPP defaults below).
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'shopkart');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'ShopKart');
define('BASE_URL', '/shopkart');
define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');
