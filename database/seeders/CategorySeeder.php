<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Batik Tulis', 'icon' => 'images/products/kain-tulis-beber.jpg', 'description' => 'Kain dan busana batik tulis asli Pacitan buatan tangan.'],
            ['name' => 'Batik Cap', 'icon' => 'images/products/kemeja-pria-kawung.jpg', 'description' => 'Koleksi batik teknik cap halus motif klasik.'],
            ['name' => 'Kemeja', 'icon' => 'images/products/kemeja-couple-beber.jpg', 'description' => 'Kemeja pria dan pasangan motif Beber Pace & Sogan.'],
            ['name' => 'Wanita', 'icon' => 'images/products/blouse-wanita-teal.jpg', 'description' => 'Blouse, dress, dan selendang batik wanita.'],
            ['name' => 'Selendang', 'icon' => 'images/products/selendang-maroon-beber.jpg', 'description' => 'Selendang dan outer batik tulis khas Pacitan.'],
        ];

        foreach ($categories as $category) {
            $slug = Str::slug($category['name']);
            Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
