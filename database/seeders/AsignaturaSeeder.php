<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AsignaturaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run()
    {
        \App\Models\Asignatura::insert([
            ['nombre' => 'Matemáticas', 'nivel' => 'Primaria'],
            ['nombre' => 'Física', 'nivel' => 'Secundaria'],
            ['nombre' => 'Programación', 'nivel' => 'Universitario'],
        ]);
    }

}
