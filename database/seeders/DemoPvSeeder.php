<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\DeliberationPv;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoPvSeeder extends Seeder
{
    public function run(): void
    {
        $year    = AcademicYear::where('is_active', true)->firstOrFail();
        
        // On récupère le CD de la filière IG pour lui attribuer les PV
        $ig      = \App\Models\Program::where('code', 'IG')->firstOrFail();
        $cdIg    = User::where('role', 'cd')->where('program_id', $ig->id)->firstOrFail();

        // Un faux fichier PDF basique pour la démo
        $pdf = <<<PDF
%PDF-1.4
1 0 obj
<< /Type /Catalog /Pages 2 0 R >>
endobj
2 0 obj
<< /Type /Pages /Kids [3 0 R] /Count 1 >>
endobj
3 0 obj
<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] >>
endobj
xref
0 4
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
trailer
<< /Size 4 /Root 1 0 R >>
startxref
190
%%EOF
PDF;

        // On cherche les VRAIES classes qu'on a créées dans ClassRoomSeeder
        $demoClasses = ['IG2-A', 'IG3-ARI', 'IG3-AIP'];

        foreach ($demoClasses as $index => $className) {
            $class = ClassRoom::where('name', $className)->firstOrFail();
            
            $filePath = "pvs/demo_{$index}.pdf";
            Storage::disk('local')->put($filePath, $pdf);

            DeliberationPv::updateOrCreate(
                [
                    'academic_year_id' => $year->id,
                    'class_id'         => $class->id, // On utilise l'ID de la classe
                ],
                [
                    'program_id'        => $class->program_id, // Déduit
                    'level_id'          => $class->level_id,   // Déduit
                    'class_name'        => $class->name,       // Ex: IG2-A
                    'specialty'         => $class->specialty,  // Déduit (ARI, AIP ou null)
                    'deliberation_date' => '2026-07-15',
                    'file_path'         => $filePath,
                    'file_name'         => basename($filePath),
                    'file_type'         => 'application/pdf',
                    'file_size'         => strlen($pdf),
                    'status'            => DeliberationPv::STATUS_SOUMIS,
                    'created_by'        => $cdIg->id,
                ]
            );
        }

        $this->command->info('PV de démo créés : 3 (IG2-A, IG3-ARI, IG3-AIP)');
    }
}