<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Major;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Major::create(['name' => 'IPA', 'description' => 'Ilmu Pengetahuan Alam']);
        Major::create(['name' => 'IPS', 'description' => 'Ilmu Pengetahuan Sosial']);
        Major::create(['name' => 'Bahasa', 'description' => 'Jurusan Bahasa dan Sastra']);
    }
}