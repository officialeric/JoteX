<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Expense;
use Carbon\Carbon;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $expenses = [
            [
                'date' => Carbon::now()->subDays(30),
                'name' => 'Office Rent',
                'description' => 'Monthly office rent payment for business premises',
                'amount' => 800000,
                'category' => 'Rent',
                'notes' => 'Paid to landlord for main office space',
            ],
            [
                'date' => Carbon::now()->subDays(25),
                'name' => 'Electricity Bill',
                'description' => 'Monthly electricity consumption for office',
                'amount' => 150000,
                'category' => 'Utilities',
                'notes' => 'TANESCO bill payment',
            ],
            [
                'date' => Carbon::now()->subDays(20),
                'name' => 'Office Supplies',
                'description' => 'Stationery, papers, pens, and other office materials',
                'amount' => 75000,
                'category' => 'Office Supplies',
                'notes' => 'Purchased from local stationery shop',
            ],
            [
                'date' => Carbon::now()->subDays(15),
                'name' => 'Vehicle Fuel',
                'description' => 'Fuel for delivery vehicle',
                'amount' => 120000,
                'category' => 'Transportation',
                'notes' => 'Petrol for company vehicle',
            ],
            [
                'date' => Carbon::now()->subDays(12),
                'name' => 'Marketing Materials',
                'description' => 'Printing of business cards and flyers',
                'amount' => 45000,
                'category' => 'Marketing',
                'notes' => 'Promotional materials for new clients',
            ],
            [
                'date' => Carbon::now()->subDays(10),
                'name' => 'Internet Service',
                'description' => 'Monthly internet subscription',
                'amount' => 85000,
                'category' => 'Utilities',
                'notes' => 'High-speed internet for office operations',
            ],
            [
                'date' => Carbon::now()->subDays(8),
                'name' => 'Equipment Maintenance',
                'description' => 'Repair and maintenance of office equipment',
                'amount' => 200000,
                'category' => 'Maintenance',
                'notes' => 'Fixed printer and computer issues',
            ],
            [
                'date' => Carbon::now()->subDays(5),
                'name' => 'Professional Services',
                'description' => 'Accounting and legal consultation fees',
                'amount' => 300000,
                'category' => 'Professional Services',
                'notes' => 'Monthly retainer for accountant and lawyer',
            ],
            [
                'date' => Carbon::now()->subDays(3),
                'name' => 'Insurance Premium',
                'description' => 'Business insurance monthly premium',
                'amount' => 180000,
                'category' => 'Insurance',
                'notes' => 'Comprehensive business coverage',
            ],
            [
                'date' => Carbon::now()->subDays(1),
                'name' => 'Staff Training',
                'description' => 'Employee training and development program',
                'amount' => 250000,
                'category' => 'Training',
                'notes' => 'Skills development workshop for team',
            ],
        ];

        foreach ($expenses as $expense) {
            Expense::create($expense);
        }
    }
}
