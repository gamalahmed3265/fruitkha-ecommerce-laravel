<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
use App\Models\Product;
use App\Models\News;
use Illuminate\Support\Str;

class EcommerceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Strawberry', 'slug' => 'strawberry'],
            ['name' => 'Berry', 'slug' => 'berry'],
            ['name' => 'Lemon', 'slug' => 'lemon'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $products = [
            [
                'name' => 'Strawberry',
                'slug' => 'strawberry-product',
                'description' => 'Fresh and organic strawberries.',
                'price' => 85.00,
                'image' => 'assets/img/products/product-img-1.jpg',
                'category_id' => 1,
                'is_featured' => true
            ],
            [
                'name' => 'Berry',
                'slug' => 'berry-product',
                'description' => 'Delicious mixed berries.',
                'price' => 70.00,
                'image' => 'assets/img/products/product-img-2.jpg',
                'category_id' => 2,
                'is_featured' => true
            ],
            [
                'name' => 'Lemon',
                'slug' => 'lemon-product',
                'description' => 'Zesty organic lemons.',
                'price' => 35.00,
                'image' => 'assets/img/products/product-img-3.jpg',
                'category_id' => 3,
                'is_featured' => true
            ],
            [
                'name' => 'Avocado',
                'slug' => 'avocado-product',
                'description' => 'Creamy ripe avocados.',
                'price' => 50.00,
                'image' => 'assets/img/products/product-img-4.jpg',
                'category_id' => 2,
                'is_featured' => false
            ],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }

        $news = [
            [
                'title' => 'You will vainly look for fruit on it in autumn.',
                'slug' => 'news-1',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatibus laborum autem, dolores inventore, beatae nam.',
                'image' => 'assets/img/latest-news/news-bg-1.jpg',
                'author' => 'Admin'
            ],
            [
                'title' => 'A man\'s worth has its season, like tomato.',
                'slug' => 'news-2',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatibus laborum autem, dolores inventore, beatae nam.',
                'image' => 'assets/img/latest-news/news-bg-2.jpg',
                'author' => 'Admin'
            ],
            [
                'title' => 'Good thoughts bear good fresh juicy fruit.',
                'slug' => 'news-3',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatibus laborum autem, dolores inventore, beatae nam.',
                'image' => 'assets/img/latest-news/news-bg-3.jpg',
                'author' => 'Admin'
            ],
        ];

        foreach ($news as $n) {
            News::create($n);
        }
    }
}
