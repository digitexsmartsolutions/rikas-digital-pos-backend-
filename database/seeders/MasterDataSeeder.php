<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ExpenseCategory;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic items and gadgets'],
            ['name' => 'Groceries', 'description' => 'Food and grocery items'],
            ['name' => 'Clothing', 'description' => 'Apparel and clothing'],
            ['name' => 'Furniture', 'description' => 'Furniture and home decor'],
            ['name' => 'Health & Beauty', 'description' => 'Health and beauty products'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Brands
        $brands = [
            ['name' => 'Samsung'],
            ['name' => 'Apple'],
            ['name' => 'LG'],
            ['name' => 'Sony'],
            ['name' => 'Coca Cola'],
            ['name' => 'Pepsi'],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }

        // Expense Categories
        $expenseCategories = [
            ['name' => 'Rent', 'description' => 'Store rent'],
            ['name' => 'Utilities', 'description' => 'Water, electricity, internet'],
            ['name' => 'Maintenance', 'description' => 'Equipment maintenance'],
            ['name' => 'Supplies', 'description' => 'Office and store supplies'],
            ['name' => 'Other', 'description' => 'Miscellaneous expenses'],
        ];

        foreach ($expenseCategories as $category) {
            ExpenseCategory::create($category);
        }
    }
}
