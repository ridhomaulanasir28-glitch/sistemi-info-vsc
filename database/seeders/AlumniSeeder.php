<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Alumni;
use App\Models\User;
use App\Models\Major;
use App\Models\Batch;

class AlumniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alumniUsers = User::where('role', 'alumni')->get();
        $majors = Major::all();
        $batches = Batch::all();

        foreach ($alumniUsers as $user) {
            Alumni::create([
                'user_id' => $user->id,
                'nisn' => 'NISN' . rand(100000, 999999),
                'address' => fake()->address(),
                'phone' => fake()->phoneNumber(),
                'birth_date' => fake()->date(),
                'major_id' => $majors->random()->id,
                'batch_id' => $batches->random()->id,
                'last_education' => fake()->randomElement(['SMA', 'SMK', 'D3', 'S1']),
                'current_job' => fake()->jobTitle(),
            ]);
        }
    }
}