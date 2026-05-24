<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Role as RoleEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    protected const GUARD = 'web';

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $now = now();

        $rows = array_map(fn (RoleEnum $role) => [
            'name'       => $role->value,
            'guard_name' => self::GUARD,
            'created_at' => $now,
            'updated_at' => $now,
        ], RoleEnum::cases());

        Role::upsert($rows, ['name', 'guard_name'], ['updated_at']);
    }
}
