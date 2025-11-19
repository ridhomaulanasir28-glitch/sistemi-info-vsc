<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Batch;

class BatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Batch::create(['year' => '2018', 'description' => 'Angkatan Lulusan 2018']);
        Batch::create(['year' => '2019', 'description' => 'Angkatan Lulusan 2019']);
        Batch::create(['year' => '2020', 'description' => 'Angkatan Lulusan 2020']);
        Batch::create(['year' => '2021', 'description' => 'Angkatan Lulusan 2021']);
    }
}