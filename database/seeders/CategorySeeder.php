<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Futsal',
                'slug' => 'futsal',
                'description' => 'Lapangan futsal indoor dan sintetis untuk permainan 5 vs 5.',
                'is_active' => true,
            ],
            [
                'name' => 'Badminton',
                'slug' => 'badminton',
                'description' => 'Lapangan badminton indoor dengan lantai karpet standar turnamen.',
                'is_active' => true,
            ],
            [
                'name' => 'Pilates',
                'slug' => 'pilates',
                'description' => 'Studio pilates ber-AC untuk kelas reformer maupun mat & core.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::withTrashed()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => $category['is_active'],
                    'deleted_at' => null,
                ]
            );
        }
    }
}
