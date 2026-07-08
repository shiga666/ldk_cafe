<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Seed Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@ldkcafe.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);

        // Seed Cashier
        User::create([
            'name' => 'Cashier One',
            'email' => 'cashier@ldkcafe.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);

        // Seed Chef
        User::create([
            'name' => 'Chef One',
            'email' => 'chef@ldkcafe.com',
            'password' => Hash::make('password'),
            'role' => 'chef',
        ]);

        // Seed Member
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'member',
        ]);

        // Seed Products
        Product::create([
            'name' => 'Espresso',
            'description' => 'Strong black coffee.',
            'price' => 15000,
            'category' => 'Coffee',
            'stock' => 100,
        ]);

        Product::create([
            'name' => 'Latte',
            'description' => 'Coffee with steamed milk.',
            'price' => 25000,
            'category' => 'Coffee',
            'stock' => 100,
        ]);

        Product::create([
            'name' => 'Croissant',
            'description' => 'Buttery flaky pastry.',
            'price' => 20000,
            'category' => 'Pastry',
            'stock' => 50,
        ]);
    }
}
