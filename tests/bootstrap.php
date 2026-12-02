<?php

declare(strict_types=1);

define('APP_TESTING', true);
define('PRIVATE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', PRIVATE_PATH . '/public');

require_once PRIVATE_PATH . '/vendor/autoload.php';

use App\Core\Config;
use App\Core\Database;
use App\Core\Env;
use App\Core\Session;

if (is_file(PRIVATE_PATH . '/.env')) {
    Env::load(PRIVATE_PATH . '/.env');
}

Env::set('APP_ENV', 'testing');
Env::set('APP_DEBUG', 'true');

Config::reset();
Database::reset();
Session::enableMemoryMode(true);
