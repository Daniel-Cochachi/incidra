<?php

namespace Database\Seeders;

use App\Enums\RolUsuario;
use App\Models\Departamento;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        $usuarios = [
            [
                'nombre' => 'Administrador General',
                'email' => 'admin@incidra.test',
                'rol' => RolUsuario::ADMINISTRADOR,
                'departamento' => 'Administración',
            ],
            [
                'nombre' => 'Técnico de Soporte',
                'email' => 'tecnico@incidra.test',
                'rol' => RolUsuario::TECNICO,
                'departamento' => 'Tecnologías de la Información',
            ],
            [
                'nombre' => 'Empleado de Contabilidad',
                'email' => 'empleado@incidra.test',
                'rol' => RolUsuario::EMPLEADO,
                'departamento' => 'Contabilidad',
            ],
        ];

        foreach ($usuarios as $datos) {

            $departamento = Departamento::where(
                'nombre',
                $datos['departamento']
            )->firstOrFail();

            $usuario = Usuario::firstOrNew([
                'email' => $datos['email'],
            ]);

            if (!$usuario->exists) {
                $usuario->nombre = $datos['nombre'];
                $usuario->password = Hash::make('IncidraDemo123!');
                $usuario->rol = $datos['rol'];
                $usuario->departamento_id = $departamento->id;

                $usuario->save();
            }
        }
    }
}