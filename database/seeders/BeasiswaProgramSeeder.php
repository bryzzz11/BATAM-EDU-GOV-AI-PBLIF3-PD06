<?php

namespace Database\Seeders;

use App\Models\BeasiswaProgram;
use Illuminate\Database\Seeder;

class BeasiswaProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (BeasiswaProgram::defaultProgramsData() as $program) {
            BeasiswaProgram::updateOrCreate(
                ['kode' => $program['kode']],
                $program
            );
        }
    }
}
