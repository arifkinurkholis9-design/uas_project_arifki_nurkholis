<?php

use Symfony\Component\Console\Input\ArgvInput;

define('LARAVEL_START', microtime(true));

require dirname(__DIR__).'/vendor/autoload.php';

$app = require __DIR__.'/app.php';

exit($app->handleCommand(new ArgvInput([
    'artisan',
    'migrate',
    '--force',
    '--seed',
])));
