<?php

define('LARAVEL_START', microtime(true));

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$command = new \App\Console\Commands\BackfillTuitions();
$output = new \Illuminate\Console\OutputStyle(
    new \Symfony\Component\Console\Input\ArrayInput([]),
    new \Symfony\Component\Console\Output\ConsoleOutput()
);
$command->setOutput($output);

exit($command->handle() ?? 0);
