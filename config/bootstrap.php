<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

if (!isset($_SERVER['APP_RUNTIME_OPTIONS'])) {
    $_SERVER['APP_RUNTIME_OPTIONS'] = [
        'project_dir' => dirname(__DIR__),
    ];
}

if (!isset($_SERVER['APP_ENV'])) {
    (new Dotenv())->usePutenv()->loadEnv(dirname(__DIR__).'/.env');
}
