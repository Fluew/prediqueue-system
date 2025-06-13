<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Employee;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Services
        $cashier = Service::create([
            'name' => 'Cashier',
            'prefix' => 'CS',
            'active' => true,
        ]);

        $registrar = Service::create([
            'name' => 'Registrar',
            'prefix' => 'RG',
            'active' => true,
        ]);

        $admission = Service::create([
            'name' => 'Admission',
            'prefix' => 'AD',
            'active' => true,
        ]);

        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@prediqueue.com',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // Create Employees
        Employee::create([
            'name' => 'John Cashier',
            'username' => 'cashier1',
            'password' => Hash::make('password'),
            'service_id' => $cashier->id,
            'active' => true,
        ]);

        Employee::create([
            'name' => 'Jane Registrar',
            'username' => 'registrar1',
            'password' => Hash::make('password'),
            'service_id' => $registrar->id,
            'active' => true,
        ]);

        Employee::create([
            'name' => 'Bob Admission',
            'username' => 'admission1',
            'password' => Hash::make('password'),
            'service_id' => $admission->id,
            'active' => true,
        ]);
    }
}
