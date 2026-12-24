<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $products = [
            [
                'category_slug' => 'kemeja',
                'name' => 'Batik Tulis Beber Pace - Kemeja Wanita & Pria',
                'motif' => 'Wayang Beber',
                'description' => "Hadir dengan keindahan Batik Tulis Beber Pace yang mengangkat perpaduan seni khas Pacitan, terinspirasi dari kisah Wayang Beber dan kekayaan alam buah Pace mengkudu. Setiap motif dibuat dengan proses canting tulis secara manual.\n\n• Jenis: Batik Tulis\n• Model: Kemeja Wanita & Pria\n• Bahan: Katun Primisima Halus\n• Ukuran: S, M, L, XL\n• Asal: Pace, Pacitan, Jawa Timur",
                'price' => 750000,
                'old_price' => 850000,
                'stock' => 12,
                'rating' => 4.9,
                'sold' => 64,
                'image' => 'images/products/kemeja-couple-beber.jpg',
            ],
            [
                'category_slug' => 'batik-tulis',
                'name' => 'Kain Batik Tulis Beber Pace',
                'motif' => 'Beber Pace Sogan',
                'description' => "Kain panjang batik tulis motif Beber Pace bernuansa cokelat sogan klasik dan hitam pekat. Cocok dijadikan kemeja formal, kebaya, maupun koleksi kain warisan.\n\n• Jenis: Batik Tulis\n• Ukuran Kain: 2,2 m x 1,15 m\n• Bahan: Katun Primisima\n• Asal: Pace, Pacitan, Jawa Timur",
                'price' => 500000,
                'old_price' => 600000,
                'stock' => 10,
                'rating' => 5.0,
                'sold' => 48,
                'image' => 'images/products/kain-tulis-beber.jpg',
            ],
            [
                'category_slug' => 'selendang',
                'name' => 'Selendang Batik Tulis Beber Maroon',
                'motif' => 'Floral Beber',
                'description' => "Selendang batik tulis dengan warna dasar maroon tua dan sentuhan motif flora khas Pacitan. Nyaman dikenakan sebagai outer kebaya atau pelengkap acara adat.\n\n• Jenis: Batik Tulis\n• Bahan: Katun Primisima Halus\n• Ukuran: 200 cm x 55 cm",
                'price' => 440000,
                'old_price' => 520000,
                'stock' => 9,
                'rating' => 4.8,
                'sold' => 39,
                'image' => 'images/products/selendang-maroon-beber.jpg',
            ],
            [
                'category_slug' => 'batik-cap',
                'name' => 'Kemeja Pria Sogan Kawung',
                'motif' => 'Kawung Sogan',
                'description' => "Kemeja batik lengan panjang berpotongan rapi dengan motif Kawung klasik cokelat sogan. Dilengkapi lapisan furing halus yang sejuk dipakai seharian.\n\n• Jenis: Batik Cap Halus\n• Ukuran: S, M, L, XL\n• Bahan: Katun Primisima",
                'price' => 235000,
                'old_price' => 290000,
                'stock' => 20,
                'rating' => 4.8,
                'sold' => 112,
                'image' => 'images/products/kemeja-pria-kawung.jpg',
            ],
            [
                'category_slug' => 'wanita',
                'name' => 'Blouse Batik Mega Mendung Teal',
                'motif' => 'Mega Mendung',
                'description' => "Blouse batik wanita warna biru teal lembut dengan perpaduan motif awan tradisional dan aksen cokelat tua. Cocok untuk kerja maupun acara santai.\n\n• Jenis: Batik Cap\n• Ukuran: S, M, L, XL\n• Bahan: Katun Breathable",
                'price' => 210000,
                'old_price' => 260000,
                'stock' => 16,
                'rating' => 4.9,
                'sold' => 87,
                'image' => 'images/products/blouse-wanita-teal.jpg',
            ],
            [
                'category_slug' => 'batik-tulis',
                'name' => 'Kain Batik Tulis Parang Klasik',
                'motif' => 'Parang Sogan',
                'description' => "Kain batik tulis tangan motif Parang berpadu nuansa sogan hangat. Dikerjakan teliti selama beberapa pekan oleh perajin Batik Beber Pace.\n\n• Jenis: Batik Tulis\n• Ukuran Kain: 2,2 m x 1,15 m\n• Stok Terbatas",
                'price' => 580000,
                'old_price' => 680000,
                'stock' => 4,
                'rating' => 4.9,
                'sold' => 31,
                'image' => 'images/products/kain-tulis-beber.jpg',
            ],
        ];

        foreach ($products as $data) {
            $categoryId = $categories[$data['category_slug']] ?? null;
            if (! $categoryId) {
                continue;
            }

            $slug = Str::slug($data['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryId,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'motif' => $data['motif'],
                    'price' => $data['price'],
                    'old_price' => $data['old_price'],
                    'stock' => $data['stock'],
                    'rating' => $data['rating'],
                    'sold' => $data['sold'],
                    'image' => $data['image'],
                    'is_active' => true,
                ]
            );
        }
    }
}
