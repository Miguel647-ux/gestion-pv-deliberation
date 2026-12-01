<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
    AcademicYearSeeder::class,
    ProgramSeeder::class,
    LevelSeeder::class,
    UserSeeder::class,
    ClassRoomSeeder::class, // <-- Ajoute cette ligne
    DemoPvSeeder::class,
]);
    }
}