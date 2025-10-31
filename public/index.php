<?php

use App\Kernel;

require_once dirname(__DIR__).'/config/bootstrap.php';

return function (array $context) {
    $kernel = new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);

    return $kernel;
};
