<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Customer::create([
                'phone' => '034' . rand(1000000, 9999999),
                'first_name' => 'Prénom'.$i,
                'last_name' => 'Nom'.$i,
                'email' => 'client'.$i.'@example.com',
            ]);
        }
    }
}
