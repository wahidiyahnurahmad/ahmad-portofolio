<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('education_histories')->insert([
        [
            'school_name' => 'SMK Negeri 1 Klaten',
            'degree' => 'Rekayasa Perangkat Lunak',
            'start_year' => 2019,
            'end_year' => 2022,
        ],
        [
            'school_name' => 'Universitas ABC',
            'degree' => 'Informatika',
            'start_year' => 2022,
            'end_year' => null,
        ],
    ]);
    }
}
