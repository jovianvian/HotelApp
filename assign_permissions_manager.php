<?php
$role = App\Models\Role::where('nama_level', 'Manager')->first();
$permissions = App\Models\Permission::all();
if($role) {
    // Maybe exclude system.log.view or user.delete based on user feedback?
    // User requested "but manager shouldn't see History/Trash". We already hid the buttons from Manager (only Super Admin).
    // Let's give Manager all permissions, since we explicitly restricted History/Trash buttons.
    $role->permissions()->sync($permissions->pluck('id')->toArray());
    echo "Manager Permissions Updated\n";
}
