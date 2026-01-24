<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'TechSupplies Inc',
                'email' => 'contact@techsupplies.com',
                'phone' => '+33 1 23 45 67 89',
                'address' => '123 Tech Street, Paris, France'
            ],
            [
                'name' => 'Global Distribution Ltd',
                'email' => 'sales@globaldist.com',
                'phone' => '+33 2 34 56 78 90',
                'address' => '456 Commerce Avenue, Lyon, France'
            ],
            [
                'name' => 'Premium Goods Co',
                'email' => 'info@premiumgoods.com',
                'phone' => '+33 3 45 67 89 01',
                'address' => '789 Quality Blvd, Marseille, France'
            ],
            [
                'name' => 'Quick Supply Services',
                'email' => 'orders@quicksupply.com',
                'phone' => '+33 4 56 78 90 12',
                'address' => '321 Fast Lane, Toulouse, France'
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
