<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Branch;
use App\Models\Setting;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default branch
        $hq = Branch::firstOrCreate([
            'code' => 'HQ'
        ], [
            'name' => 'Evolution Dental HQ',
            'email' => 'hq@evolutiondental.test',
            'phone' => '+254700000000',
            'city' => 'Nairobi',
            'country' => 'Kenya',
            'is_active' => true,
        ]);

        // Roles
        $roles = [
            'super-admin', 'admin', 'dentist', 'nurse', 'receptionist', 'accountant', 'hr', 'store-manager'
        ];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Minimal permissions (expand later)
        $permissions = [
            'manage branches','manage users','manage inventory','manage billing','view reports','manage procedures','manage lab-tests'
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }
        // Assign all permissions to admin roles
        Role::whereIn('name', ['super-admin','admin'])->get()->each(function($role){
            $role->syncPermissions(Permission::all());
        });

        // Super admin user
        $super = User::firstOrCreate([
            'email' => 'super@evolutiondental.test'
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'branch_id' => $hq->id,
            'employment_type' => 'permanent',
        ]);
        $super->assignRole('super-admin');

        // Settings
        Setting::updateOrCreate(['key' => 'brand.name'], ['value' => 'Evolution Dental']);
        Setting::updateOrCreate(['key' => 'brand.colors.primary'], ['value' => '#D50000']); // red
        Setting::updateOrCreate(['key' => 'brand.colors.secondary'], ['value' => '#000000']); // black
        Setting::updateOrCreate(['key' => 'brand.colors.accent'], ['value' => '#EEEEEE']); // light grey
        Setting::updateOrCreate(['key' => 'notifications.email.from'], ['value' => 'no-reply@evolutiondental.test']);
        Setting::updateOrCreate(['key' => 'mpesa.environment'], ['value' => 'sandbox']);
    }
}
