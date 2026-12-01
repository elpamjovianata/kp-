<?php
declare(strict_types=1);

define('APP_PATH', __DIR__);

spl_autoload_register(static function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = APP_PATH . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require APP_PATH . '/core/helpers.php';

$config = require APP_PATH . '/../config/config.php';
date_default_timezone_set($config['timezone']);
ini_set('display_errors', '0');
Database::configure($config['db']);

return $config;
