<?php
declare(strict_types=1);

/**
 * AtlasDocs — Aegis Lab 02 (Local File Inclusion)
 *
 * Shared bootstrap: constants, error handling and small libraries.
 * No external dependencies, no Composer required.
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

define('APP_ROOT', dirname(__DIR__));
define('STORAGE_DIR', APP_ROOT . '/storage');
define('FLAG_PATH', STORAGE_DIR . '/flag.php');

define('LAB_SLUG', 'lfi');
define('LAB_CODE', '02');
define('LAB_NAME', 'Local File Inclusion');
define('LAB_DIFFICULTY', 'Easy');
define('LAB_PORT', 8082);
define('LAB_REPO', 'https://github.com/issamdbg/php-lab-lfi');

if (!is_dir(STORAGE_DIR)) {
    mkdir(STORAGE_DIR, 0775, true);
}

require_once __DIR__ . '/Flag.php';
require_once __DIR__ . '/layout.php';
