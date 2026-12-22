<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'slug');

        $facilities = [
            [
                'category_slug' => 'futsal',
                'name' => 'Arena Futsal Pro A',
                'slug' => 'arena-futsal-pro-a',
                'location' => 'Jakarta Selatan',
                'address' => 'Jl. Kemang Raya No. 45, Jakarta Selatan',
                'price_per_hour' => 180000,
                'capacity' => 10,
                'photo_path' => 'images/facilities/arena-futsal-pro-a.jpg',
                'description' => 'Lapangan futsal rumput sintetis premium lengkap dengan ruang ganti, loker, dan lampu LED anti-silau.',
            ],
            [
                'category_slug' => 'futsal',
                'name' => 'Lapangan Futsal Indoor B',
                'slug' => 'lapangan-futsal-indoor-b',
                'location' => 'Jakarta Barat',
                'address' => 'Jl. Tanjung Duren Utara No. 18, Jakarta Barat',
                'price_per_hour' => 150000,
                'capacity' => 10,
                'photo_path' => 'images/facilities/lapangan-futsal-indoor-b.jpg',
                'description' => 'Lapangan futsal lantai interlock indoor dengan ventilasi baik dan area parkir luas.',
            ],
            [
                'category_slug' => 'badminton',
                'name' => 'Court Badminton Hall 1',
                'slug' => 'court-badminton-hall-1',
                'location' => 'Jakarta Selatan',
                'address' => 'Jl. Fatmawati Raya No. 88, Jakarta Selatan',
                'price_per_hour' => 85000,
                'capacity' => 4,
                'photo_path' => 'images/facilities/court-badminton-hall-1.jpg',
                'description' => 'Lapangan badminton karpet vinyl hijau dengan tinggi plafon 11 meter dan pencahayaan merata.',
            ],
            [
                'category_slug' => 'badminton',
                'name' => 'Court Badminton VIP 2',
                'slug' => 'court-badminton-vip-2',
                'location' => 'Tangerang BSD',
                'address' => 'Kawasan Olahraga BSD Blok C2, Tangerang',
                'price_per_hour' => 100000,
                'capacity' => 4,
                'photo_path' => 'images/facilities/court-badminton-vip-2.jpg',
                'description' => 'Lapangan badminton ruang ber-AC dengan bangku penonton dan fasilitas kantin di area lobi.',
            ],
            [
                'category_slug' => 'pilates',
                'name' => 'Studio Pilates Reformer 1',
                'slug' => 'studio-pilates-reformer-1',
                'location' => 'Jakarta Selatan',
                'address' => 'Jl. Senopati No. 21, Jakarta Selatan',
                'price_per_hour' => 250000,
                'capacity' => 8,
                'photo_path' => 'images/facilities/studio-pilates-reformer-1.jpg',
                'description' => 'Studio pilates dilengkapi 8 unit reformer, cermin penuh, ruang bilas, dan perlengkapan latihan lengkap.',
            ],
            [
                'category_slug' => 'pilates',
                'name' => 'Studio Pilates Mat & Core',
                'slug' => 'studio-pilates-mat-core',
                'location' => 'Bandung',
                'address' => 'Jl. Riau No. 102, Bandung',
                'price_per_hour' => 175000,
                'capacity' => 12,
                'photo_path' => 'images/facilities/studio-pilates-mat-core.jpg',
                'description' => 'Studio pilates terang dan tenang untuk sesi mat, core training, serta kelas kelompok kecil.',
            ],
        ];

        foreach ($facilities as $item) {
            $categoryId = $categories->get($item['category_slug']);
            if (! $categoryId) {
                continue;
            }

            Facility::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'location' => $item['location'],
                    'address' => $item['address'],
                    'price_per_hour' => $item['price_per_hour'],
                    'capacity' => $item['capacity'],
                    'photo_path' => $item['photo_path'],
                    'description' => $item['description'],
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );
        }
    }
}
