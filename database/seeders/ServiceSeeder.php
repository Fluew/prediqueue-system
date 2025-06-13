<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'name' => 'Cashier',
                'prefix' => 'C',
                'active' => true
            ],
            [
                'name' => 'Registrar',
                'prefix' => 'R',
                'active' => true
            ],
            [
                'name' => 'Admission',
                'prefix' => 'A',
                'active' => true
            ]
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
    }
} 