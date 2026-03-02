<?php

// 1. Update User Emails
$emails = [
    'superadmin' => 'sadmin@gmail.com',
    'owner' => 'owner@gmail.com',
    'manager' => 'manager@gmail.com',
    'admin' => 'admin@gmail.com',
    'resepsionis' => 'resepsionis@gmail.com',
    'housekeeping' => 'housekeeping@gmail.com',
    'keuangan' => 'keuangan@gmail.com',
    'tamu' => 'tamu@gmail.com'
];

foreach ($emails as $username => $newEmail) {
    $user = \App\Models\User::where('username', $username)->first();
    if ($user) {
        $user->email = $newEmail;
        $user->save();
        echo "Updated $username email to $newEmail\n";
    } else {
        echo "User $username not found.\n";
    }
}

// 2. Fix Housekeeping Permission (Remove reservation.view)
$housekeepingRole = \App\Models\Role::where('nama_level', 'Housekeeping')->first();
$reservationViewPerm = \App\Models\Permission::where('nama_permission', 'reservation.view')->first();

if ($housekeepingRole && $reservationViewPerm) {
    if ($housekeepingRole->permissions()->where('id', $reservationViewPerm->id)->exists()) {
        $housekeepingRole->permissions()->detach($reservationViewPerm->id);
        echo "Removed reservation.view permission from Housekeeping role.\n";
    } else {
        echo "Housekeeping does not have reservation.view permission.\n";
    }
} else {
    echo "Role or permission not found.\n";
}

echo "Database update completed.\n";
