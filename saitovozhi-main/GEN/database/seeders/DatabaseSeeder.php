<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Farmer;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create roles and permissions
        $this->call(RolePermissionSeeder::class);
        
        // Create categories
        $this->call(CategorySeeder::class);

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@farmmarketplace.com',
            'password' => Hash::make('password'),
            'phone' => '+7 (999) 123-45-67',
            'address' => 'Москва, ул. Примерная, д. 1',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create farmer user
        $farmerUser = User::create([
            'name' => 'Иван Петров',
            'email' => 'farmer@farmmarketplace.com',
            'password' => Hash::make('password'),
            'phone' => '+7 (999) 234-56-78',
            'address' => 'Московская область, д. Зеленое',
            'is_active' => true,
        ]);
        $farmerUser->assignRole('farmer');

        // Create farmer profile
        $farmer = Farmer::create([
            'user_id' => $farmerUser->id,
            'farm_name' => 'Эко-ферма "Зеленые поля"',
            'description' => 'Семейная ферма, специализирующаяся на выращивании органических овощей и фруктов. Работаем уже более 10 лет, используем только натуральные удобрения.',
            'location' => 'Московская область',
            'certification' => 'Органическое земледелие',
            'contact_info' => [
                'phone' => '+7 (999) 234-56-78',
                'email' => 'farmer@farmmarketplace.com',
                'website' => 'https://greenfields.ru',
            ],
            'is_verified' => true,
            'rating' => 4.8,
            'total_orders' => 156,
        ]);

        // Create customer user
        $customer = User::create([
            'name' => 'Мария Сидорова',
            'email' => 'customer@farmmarketplace.com',
            'password' => Hash::make('password'),
            'phone' => '+7 (999) 345-67-89',
            'address' => 'Москва, ул. Покупательская, д. 5',
            'is_active' => true,
        ]);
        $customer->assignRole('customer');

        // Create sample products
        $categories = Category::all();
        
        $products = [
            [
                'name' => 'Свежие помидоры',
                'description' => 'Сочные красные помидоры, выращенные в теплице без использования химикатов. Идеально подходят для салатов и приготовления соусов.',
                'price' => 250.00,
                'stock_quantity' => 50,
                'unit' => 'кг',
                'is_organic' => true,
                'is_featured' => true,
                'category' => 'vegetables',
            ],
            [
                'name' => 'Молодой картофель',
                'description' => 'Молодой картофель сорта "Ранняя роза". Нежный вкус, идеально подходит для варки и жарки.',
                'price' => 180.00,
                'stock_quantity' => 100,
                'unit' => 'кг',
                'is_organic' => true,
                'is_featured' => true,
                'category' => 'vegetables',
            ],
            [
                'name' => 'Яблоки "Антоновка"',
                'description' => 'Классический русский сорт яблок с кисло-сладким вкусом. Отлично подходят для выпечки и употребления в свежем виде.',
                'price' => 320.00,
                'stock_quantity' => 75,
                'unit' => 'кг',
                'is_organic' => true,
                'is_featured' => false,
                'category' => 'fruits',
            ],
            [
                'name' => 'Домашние яйца',
                'description' => 'Свежие яйца от кур свободного выгула. Богаты белком и витаминами.',
                'price' => 120.00,
                'stock_quantity' => 200,
                'unit' => 'десяток',
                'is_organic' => true,
                'is_featured' => true,
                'category' => 'eggs',
            ],
            [
                'name' => 'Натуральный мёд',
                'description' => 'Цветочный мёд с собственной пасеки. Собран в экологически чистых районах.',
                'price' => 800.00,
                'stock_quantity' => 30,
                'unit' => 'кг',
                'is_organic' => true,
                'is_featured' => true,
                'category' => 'honey',
            ],
            [
                'name' => 'Свежая зелень',
                'description' => 'Смесь свежей зелени: укроп, петрушка, базилик, кинза. Выращена в теплице.',
                'price' => 150.00,
                'stock_quantity' => 40,
                'unit' => 'пучок',
                'is_organic' => true,
                'is_featured' => false,
                'category' => 'herbs',
            ],
        ];

        foreach ($products as $productData) {
            $category = $categories->where('slug', $productData['category'])->first();
            
            Product::create([
                'farmer_id' => $farmer->id,
                'category_id' => $category->id,
                'name' => $productData['name'],
                'slug' => \Illuminate\Support\Str::slug($productData['name']),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'stock_quantity' => $productData['stock_quantity'],
                'unit' => $productData['unit'],
                'is_organic' => $productData['is_organic'],
                'is_featured' => $productData['is_featured'],
                'is_active' => true,
                'rating' => rand(40, 50) / 10, // Random rating between 4.0 and 5.0
                'total_reviews' => rand(5, 25),
            ]);
        }
    }
}

