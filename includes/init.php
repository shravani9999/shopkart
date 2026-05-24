<?php
/**
 * Single bootstrap file. Every page (and ajax endpoint, and admin script)
 * starts with: require_once __DIR__ . '/.../includes/init.php';
 *
 * Responsibilities:
 *   - Start the session.
 *   - Load configuration.
 *   - Register a simple autoloader for the classes/ directory.
 *   - Load shared helper functions.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

spl_autoload_register(function (string $className): void {
    $path = __DIR__ . '/../classes/' . $className . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

require_once __DIR__ . '/functions.php';
