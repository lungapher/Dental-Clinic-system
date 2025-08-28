<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            'super_admin','admin','dentist','nurse','receptionist','accountant','hr','store_manager'
        ];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // High-level permissions
        $permissions = [
            'manage.branches','manage.users','manage.inventory','manage.billing','manage.reports','manage.settings','view.branch','view.all.branches','admissions.create','admissions.update','admissions.view','invoices.create','invoices.update','invoices.view','payments.create','payments.view','lab.create','lab.update','lab.view'
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Assign default permissions to roles
        Role::findByName('super_admin')->givePermissionTo(Permission::all());
        Role::findByName('admin')->givePermissionTo([
            'manage.branches','manage.users','manage.inventory','manage.billing','manage.reports','manage.settings','view.all.branches'
        ]);
        Role::findByName('store_manager')->givePermissionTo(['manage.inventory','view.all.branches']);
        Role::findByName('accountant')->givePermissionTo(['manage.billing','invoices.view','payments.create','payments.view','manage.reports','view.all.branches']);
        Role::findByName('hr')->givePermissionTo(['manage.users','view.all.branches']);
        Role::findByName('receptionist')->givePermissionTo(['admissions.create','admissions.view','invoices.create','invoices.view','payments.create']);
        Role::findByName('nurse')->givePermissionTo(['admissions.update','admissions.view','lab.create','lab.view']);
        Role::findByName('dentist')->givePermissionTo(['admissions.update','admissions.view','lab.update','lab.view']);

        // Create a default branch
        $branch = Branch::firstOrCreate(['code' => 'HQ'], [
            'name' => 'Evolution Dental - HQ',
            'phone' => '0700000000',
            'email' => 'hq@evolutiondental.local',
            'address' => 'Nairobi',
            'city' => 'Nairobi',
            'is_active' => true,
        ]);

        // Create super admin user
        $user = User::firstOrCreate(['email' => 'superadmin@evolutiondental.local'], [
            'name' => 'Super Admin',
            'password' => bcrypt('Password123!'),
            'phone' => '0700000001',
            'default_branch_id' => $branch->id,
        ]);
        $user->assignRole('super_admin');
        $user->branches()->syncWithoutDetaching([$branch->id]);
    }
}
