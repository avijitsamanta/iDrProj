<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
	public function run(): void
	{
		// Create roles (idempotent)
		$admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
		$user  = Role::firstOrCreate(['name' => 'user',  'guard_name' => 'web']);
        $vendor = Role::firstOrCreate(['name' => 'vendor',  'guard_name' => 'web']);

		// Create an admin user if none exists
		$adminUser = User::firstOrCreate(
			['email' => 'admin@example.com'],
			['name' => 'Administrator', 'password' => bcrypt('password')]
		);
        $userUser = User::firstOrCreate(
			['email' => 'user@example.com'],
			['name' => 'User', 'password' => bcrypt('password')]
		);
        $vendorUser = User::firstOrCreate(
			['email' => 'vendor@example.com'],
			['name' => 'Vendor', 'password' => bcrypt('password')]
		);

		$adminUser->syncRoles([$admin]); // ensure role assigned
		$userUser->syncRoles([$user]); // ensure role assigned
		$vendorUser->syncRoles([$vendor]); // ensure role assigned
	}
}