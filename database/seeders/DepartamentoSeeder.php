<?php

namespace Database\Seeders;

use App\Models\Departamento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departamentos = [
            'Administración',
            'Contabilidad',
            'Recursos Humanos',
            'Ventas',
            'Logística',
            'Tecnologías de la Información'
        ];

        foreach ($departamentos as $departamento) {
            Departamento::firstOrCreate([
                'nombre' => $departamento
            ]);
        }
    }
}
