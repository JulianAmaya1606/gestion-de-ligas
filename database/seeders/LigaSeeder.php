<?php

namespace Database\Seeders;
use App\Models\Liga;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LigaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


public function run(): void
{
    Liga::factory()->count(5)->create();
}
}
