<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$ids = [2,3,7,8,6,9];
$users = User::whereIn('id', $ids)->select('id','name','role','email')->get();
echo $users->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
