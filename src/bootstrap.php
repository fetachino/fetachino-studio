<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/src/autoload.php';
require BASE_PATH . '/src/helpers.php';

use App\Core\Application;
use App\Support\Config;
use App\Support\Env;

Env::load(BASE_PATH . '/.env');
Config::load(require BASE_PATH . '/config/app.php');

date_default_timezone_set(Config::get('timezone', 'UTC'));
mb_internal_encoding('UTF-8');

$app = new Application(Config::all());

return $app;