<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Company;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first company (or create one if none exists)
        $company = Company::first();

        if (!$company) {
            $company = Company::create([
                'name' => 'Default Company',
                'status' => 1
            ]);
        }

        $categories = [
            // Credit Categories (Income/Receipt)
            ['name' => 'CASH ON HAND', 'type' => 'credit'],
            ['name' => 'ADVANCE RETURN', 'type' => 'credit'],
            ['name' => 'CASH ON BANK', 'type' => 'credit'],
            ['name' => 'INSURANCE CLAIM', 'type' => 'credit'],

            // Debit Categories (Expense/Payment)
            ['name' => 'KITCHEN EXP', 'type' => 'debit'],
            ['name' => 'WATER', 'type' => 'debit'],
            ['name' => 'FUEL', 'type' => 'debit'],
            ['name' => 'HOSPITALITY', 'type' => 'debit'],
            ['name' => 'PRODUCTION SUPPLIES', 'type' => 'debit'],
            ['name' => 'REPAIR AND MAINTENANCE', 'type' => 'debit'],
            ['name' => 'FIXED ASSETS', 'type' => 'debit'],
            ['name' => 'WAGES', 'type' => 'debit'],
            ['name' => 'ADVANCE', 'type' => 'debit'],
            ['name' => 'SALARY', 'type' => 'debit'],
            ['name' => 'OFFICE EXP', 'type' => 'debit'],
            ['name' => 'STATIONERY', 'type' => 'debit'],
            ['name' => 'PERFORMANCE APPRAISAL', 'type' => 'debit'],
            ['name' => 'ADVANCE AMOUNT', 'type' => 'debit'],
            ['name' => 'CURRENT ASSETS', 'type' => 'debit'],
            ['name' => 'RENT', 'type' => 'debit'],
            ['name' => 'ELECTRICITY', 'type' => 'debit'],
            ['name' => 'MEDICAL EXPENSES', 'type' => 'debit'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'company_id' => $company->id,
                'name' => $category['name'],
                'type' => $category['type'],
                'is_active' => 1
            ]);
        }
    }
}
