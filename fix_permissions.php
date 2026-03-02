<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$role = App\Models\Role::where('nama_level', 'Admin')->first();
$perm = App\Models\Permission::where('nama_permission', 'payment.verify')->first();
if ($role && $perm) {
    $role->permissions()->detach($perm->id);
    echo "Removed payment.verify from Admin\n";
}

$roleAdminOps = App\Models\Role::where('nama_level', 'Admin Operasional')->first();
if ($roleAdminOps && $perm) {
    $roleAdminOps->permissions()->detach($perm->id);
    echo "Removed payment.verify from Admin Operasional\n";
}

// Remove payment approve from Super Admin
$sa = App\Models\Role::where('nama_level', 'Super Admin')->first();
$permsToDrop = ['payment.verify', 'payment.refund.approve'];
foreach($permsToDrop as $pName) {
    $p = App\Models\Permission::where('nama_permission', $pName)->first();
    if($sa && $p) {
        $sa->permissions()->detach($p->id);
        echo "Removed $pName from Super Admin\n";
    }
}
