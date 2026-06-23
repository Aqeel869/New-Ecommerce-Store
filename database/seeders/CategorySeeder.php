<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Electronics',
                'slug'        => 'electronics',
                'image'       => 'assets/images/categories/electronics.jpg',
                'description' => 'Smartphones, laptops, cameras, and accessories',
                'status'      => 1, // Active
            ],
            [
                'name'        => 'Clothing & Fashion',
                'slug'        => 'clothing-fashion',
                'image'       => 'assets/images/categories/clothing.jpg',
                'description' => 'Men\'s, women\'s, and kids\' apparel and accessories',
                'status'      => 1, // Active
            ],
            [
                'name'        => 'Home & Living',
                'slug'        => 'home-living',
                'image'       => 'assets/images/categories/home-living.jpg',
                'description' => 'Furniture, decor, kitchenware, and bedding',
                'status'      => 1, // Active
            ],
            [
                'name'        => 'Sports & Fitness',
                'slug'        => 'sports-fitness',
                'image'       => 'assets/images/categories/sports.jpg',
                'description' => 'Gym equipment, outdoor gear, and sportswear',
                'status'      => 1, // Active
            ],
            [
                'name'        => 'Beauty & Personal Care',
                'slug'        => 'beauty-personal-care',
                'image'       => 'assets/images/categories/beauty.jpg',
                'description' => 'Skincare, makeup, haircare, and fragrances',
                'status'      => 1, // Active
            ],
            [
                'name'        => 'Books & Stationery',
                'slug'        => 'books-stationery',
                'image'       => 'assets/images/categories/books.jpg',
                'description' => 'Fiction, non-fiction, educational, and office supplies',
                'status'      => 0, // Inactive
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}