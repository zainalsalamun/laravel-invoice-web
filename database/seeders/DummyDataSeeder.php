<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Customers
        \App\Models\Customer::create([
            'name' => 'PT GLOBAL MEDIA DATA PRIMA',
            'address' => 'Gedung Cyber 1, Lt. 3, Jl. Kuningan Barat No. 8, Jakarta Selatan 12710',
            'email' => 'finance@gmdp.net.id',
            'phone' => '021-12345678',
        ]);

        \App\Models\Customer::create([
            'name' => 'PT REMALA ABADI',
            'address' => 'Jl. K.H. Abdullah Syafei No. 1, Jakarta Selatan',
            'email' => 'billing@remala.id',
            'phone' => '021-87654321',
        ]);

        // Create Services
        \App\Models\Service::create([
            'name' => 'Local Loop 100Mbps',
            'type' => 'Local Loop',
            'bandwidth' => '100Mbps',
            'price' => 5000000,
        ]);

        \App\Models\Service::create([
            'name' => 'Collocation Router',
            'type' => 'Collocation',
            'price' => 1500000,
        ]);

        \App\Models\Service::create([
            'name' => 'Crossconnect',
            'type' => 'Crossconnect',
            'price' => 1000000,
        ]);
    }
}
