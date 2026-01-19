<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ['name' => 'Karya Umum'],
            ['name' => 'Filsafat dan Psikologi'],
            ['name' => 'Agama'],
            ['name' => 'Ilmu Sosial'],
            ['name' => 'Bahasa'],
            ['name' => 'Ilmu Pengetahuan Alam dan Matematika'],
            ['name' => 'Teknologi'],
            ['name' => 'Seni dan Rekreasi'],
            ['name' => 'Sastra'],
            ['name' => 'Sejarah dan Geografi'],
        ]);
    }
}
