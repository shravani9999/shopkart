<?php
require_once __DIR__ . '/../includes/init.php';
User::logout();
flash('success', 'You have been logged out.');
redirect(url('admin/index.php'));
