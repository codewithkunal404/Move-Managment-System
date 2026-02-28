<?php

namespace Database\Seeders;

use App\Models\{User, Tenant, Unit, TenancyAgreement};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MoveOutDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::firstOrCreate(['email' => 'admin@demo.com'], [
            'name'     => 'Admin Manager',
            'password' => Hash::make('password'),
        ]);

        // Caretaker
        $caretaker = User::firstOrCreate(['email' => 'caretaker@demo.com'], [
            'name'     => 'John Caretaker',
            'password' => Hash::make('password'),
        ]);

        // Tenant user
        $tenantUser = User::firstOrCreate(['email' => 'tenant@demo.com'], [
            'name'     => 'Rahul Sharma',
            'password' => Hash::make('password'),
        ]);

        // Unit
        $unit = Unit::create([
            'unit_number'  => 'A-204',
            'building'     => 'Block A',
            'floor'        => 2,
            'monthly_rent' => 15000,
            'status'       => 'occupied',
        ]);

        // Tenant
        $tenant = Tenant::create([
            'name'    => 'Rahul Sharma',
            'email'   => 'rahul@demo.com',
            'phone'   => '9876543210',
            'user_id' => $tenantUser->id,
            'status'  => 'active',
        ]);

        // Agreement
        TenancyAgreement::create([
            'tenant_id'        => $tenant->id,
            'unit_id'          => $unit->id,
            'start_date'       => now()->subMonths(8),
            'monthly_rent'     => 15000,
            'security_deposit' => 30000,
            'status'           => 'active',
        ]);

        $this->command->info('Demo data seeded!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin/Manager', 'admin@demo.com', 'password'],
                ['Caretaker',     'caretaker@demo.com', 'password'],
                ['Tenant',        'tenant@demo.com', 'password'],
            ]
        );
    }
}
