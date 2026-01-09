<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Овощи',
                'slug' => 'vegetables',
                'description' => 'Свежие овощи с фермы',
                'is_active' => true,
            ],
            [
                'name' => 'Фрукты',
                'slug' => 'fruits',
                'description' => 'Сочные фрукты',
                'is_active' => true,
            ],
            [
                'name' => 'Молочные продукты',
                'slug' => 'dairy',
                'description' => 'Натуральные молочные продукты',
                'is_active' => true,
            ],
            [
                'name' => 'Мясо и птица',
                'slug' => 'meat',
                'description' => 'Свежее мясо и птица',
                'is_active' => true,
            ],
            [
                'name' => 'Яйца',
                'slug' => 'eggs',
                'description' => 'Домашние яйца',
                'is_active' => true,
            ],
            [
                'name' => 'Мёд и продукты пчеловодства',
                'slug' => 'honey',
                'description' => 'Натуральный мёд и продукты пчеловодства',
                'is_active' => true,
            ],
            [
                'name' => 'Зерновые и крупы',
                'slug' => 'grains',
                'description' => 'Натуральные зерновые и крупы',
                'is_active' => true,
            ],
            [
                'name' => 'Травы и специи',
                'slug' => 'herbs',
                'description' => 'Свежие травы и специи',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

