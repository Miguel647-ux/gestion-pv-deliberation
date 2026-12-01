<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\Program;
use App\Models\Level;
use Illuminate\Database\Seeder;

class ClassRoomSeeder extends Seeder
{
    public function run(): void
    {
        // Liste des filières qui ont des classes spécifiques (selon tes dires)
        $programs = ['IG', 'PLAN', 'GCO', 'GBA', 'GFC', 'GRH', 'STAT', 'GTL'];

        foreach ($programs as $code) {
            $program = Program::where('code', $code)->first();
            if (!$program) continue;

            if ($code === 'IG') {
                // Les classes spécifiques pour IG
                $igClasses = [
                    ['name' => 'IG1-A', 'level' => 'L1', 'specialty' => null],
                    ['name' => 'IG1-B', 'level' => 'L1', 'specialty' => null],
                    ['name' => 'IG1-C', 'level' => 'L1', 'specialty' => null],
                    ['name' => 'IG2-A', 'level' => 'L2', 'specialty' => null],
                    ['name' => 'IG2-B', 'level' => 'L2', 'specialty' => null],
                    ['name' => 'IG3-ARI', 'level' => 'L3', 'specialty' => 'ARI'],
                    ['name' => 'IG3-AIP', 'level' => 'L3', 'specialty' => 'AIP'],
                ];
                foreach ($igClasses as $c) {
                    $level = Level::where('code', $c['level'])->first();
                    if ($level) {
                        ClassRoom::updateOrCreate(
                            ['name' => $c['name']],
                            ['program_id' => $program->id, 'level_id' => $level->id, 'specialty' => $c['specialty']]
                        );
                    }
                }
            } else {
                // Pour les autres filières (ex: STAT1-A, STAT1-B, STAT2-A, STAT3-A)
                // On génère L1 A et B, L2 A, L3 A
                $otherClasses = [
                    ['name' => "{$code}1-A", 'level' => 'L1'],
                    ['name' => "{$code}1-B", 'level' => 'L1'],
                    ['name' => "{$code}2-A", 'level' => 'L2'],
                    ['name' => "{$code}3-A", 'level' => 'L3'],
                ];
                foreach ($otherClasses as $c) {
                    $level = Level::where('code', $c['level'])->first();
                    if ($level) {
                        ClassRoom::updateOrCreate(
                            ['name' => $c['name']],
                            ['program_id' => $program->id, 'level_id' => $level->id, 'specialty' => null]
                        );
                    }
                }
            }
        }
    }
}