<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$output = "";
foreach (\App\Models\Role::with('permissions')->get() as $role) {
    $output .= $role->nama_level . ': ';
    foreach ($role->permissions as $p) {
        $output .= $p->nama_permission . ', ';
    }
    $output .= PHP_EOL;
}
file_put_contents('roles.txt', $output);
