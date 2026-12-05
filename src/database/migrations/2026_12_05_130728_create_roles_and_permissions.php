<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $guardWeb = 'web';

        $roles = [
            'superadmin',
            'workspace_owner',
            'workspace_user',
            'user',
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role, 'guard_name' => $guardWeb]);
        }

        $permissions = [
            'dashboard_view',
            'view_boards_list',
            'create_board',
            'edit_board',
            'delete_board',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => $guardWeb]);
        }
    }

    public function down(): void {}
};
