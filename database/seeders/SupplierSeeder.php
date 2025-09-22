<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Mwanza Agricultural Supplies',
                'contact_person' => 'John Mwalimu',
                'phone_number' => '+255 754 123 456',
                'email' => 'info@mwanzaagri.co.tz',
                'address' => 'Nyerere Road, Mwanza, Tanzania',
                'notes' => 'Primary supplier for rice and maize products. Reliable delivery schedule.',
            ],
            [
                'name' => 'Dar es Salaam Food Distributors',
                'contact_person' => 'Sarah Kimani',
                'phone_number' => '+255 713 987 654',
                'email' => 'orders@daresfoods.com',
                'address' => 'Kariakoo Market, Dar es Salaam, Tanzania',
                'notes' => 'Specializes in cooking oil and sugar. Good pricing for bulk orders.',
            ],
            [
                'name' => 'Kilimanjaro Tea Company',
                'contact_person' => 'David Moshi',
                'phone_number' => '+255 765 456 789',
                'email' => 'sales@kiliteacompany.co.tz',
                'address' => 'Moshi Town, Kilimanjaro Region, Tanzania',
                'notes' => 'Premium tea supplier. Organic and fair trade certified products.',
            ],
            [
                'name' => 'Arusha Grain Traders',
                'contact_person' => 'Mary Ngowi',
                'phone_number' => '+255 784 321 098',
                'email' => 'contact@arushagrains.co.tz',
                'address' => 'Central Market, Arusha, Tanzania',
                'notes' => 'Wholesale grain supplier. Competitive prices for maize flour and wheat.',
            ],
            [
                'name' => 'Zanzibar Spice Merchants',
                'contact_person' => 'Ali Hassan',
                'phone_number' => '+255 776 654 321',
                'email' => 'spices@zanzibarmerchants.com',
                'address' => 'Stone Town, Zanzibar, Tanzania',
                'notes' => 'Specialty spices and seasonings. Unique products not available elsewhere.',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
