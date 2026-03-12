<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\Curso;
use App\Models\Profesor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Usuario administrador ─────────────────────────────────────────────
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@gestionpy.edu'],
            [
                'name'     => 'Administrador GestionPy',
                'password' => Hash::make('Admin1234!'),
            ]
        );

        // ── Profesores ────────────────────────────────────────────────────────
        $profWeb = Profesor::create([
            'nombre'        => 'Carlos',
            'apellido'      => 'Mendoza Ríos',
            'documento_ci'  => '3456789',
            'telefono'      => '0981-100200',
            'correo'        => 'carlos.mendoza@gestionpy.edu',
            'especialidad'  => 'Programación Web',
            'estado'        => 'activo',
            'observaciones' => 'Profesor titular de Programación Web.',
        ]);

        $profBD = Profesor::create([
            'nombre'        => 'María',
            'apellido'      => 'González Paredes',
            'documento_ci'  => '2345678',
            'telefono'      => '0981-200300',
            'correo'        => 'maria.gonzalez@gestionpy.edu',
            'especialidad'  => 'Base de Datos',
            'estado'        => 'activo',
            'observaciones' => 'Especialista en MySQL y PostgreSQL.',
        ]);

        $profInactivo = Profesor::create([
            'nombre'        => 'Roberto',
            'apellido'      => 'Aquino Torres',
            'documento_ci'  => '1234567',
            'telefono'      => '0981-300400',
            'correo'        => 'roberto.aquino@gestionpy.edu',
            'especialidad'  => 'Redes',
            'estado'        => 'inactivo',  // Profesor inactivo - NO puede asignarse
            'observaciones' => 'Temporalmente suspendido.',
        ]);

        // ── Cursos (escenario obligatorio: Programación Web cupo 30) ─────────
        $cursoPW = Curso::create([
            'nombre'           => 'Programación Web',
            'descripcion'      => 'Curso de desarrollo web con HTML, CSS, JavaScript y PHP. Incluye frameworks modernos.',
            'duracion_horas'   => 80,
            'duracion_minutos' => 0,
            'cupo_maximo'      => 30,   // CUPO MÁXIMO OBLIGATORIO: 30 alumnos
            'estado'           => 'disponible',
        ]);

        $cursoBD = Curso::create([
            'nombre'           => 'Base de Datos',
            'descripcion'      => 'Diseño y administración de bases de datos relacionales con MySQL.',
            'duracion_horas'   => 60,
            'duracion_minutos' => 0,
            'cupo_maximo'      => 25,
            'estado'           => 'disponible',
        ]);

        $cursoRedes = Curso::create([
            'nombre'           => 'Redes y Telecomunicaciones',
            'descripcion'      => 'Fundamentos de redes LAN/WAN, configuración de routers y switches.',
            'duracion_horas'   => 40,
            'duracion_minutos' => 30,
            'cupo_maximo'      => 20,
            'estado'           => 'disponible',
        ]);

        // ── Asignar profesores a cursos ───────────────────────────────────────
        // Regla: solo profesores activos. Máximo 2 cursos por profesor.
        $cursoPW->profesores()->attach($profWeb->id);    // Prof. Carlos → Prog. Web
        $cursoBD->profesores()->attach($profBD->id);     // Prof. María  → Base de Datos
        // curso Redes queda sin profesor (inactivo no puede asignarse)

        // ── Alumnos de prueba ─────────────────────────────────────────────────
        $alumnos = [
            ['nombre_completo' => 'Juan Carlos López',     'documento_ci' => '5678901', 'fecha_nacimiento' => '2000-03-15', 'correo' => 'juan.lopez@mail.com',      'estado' => 'activo'],
            ['nombre_completo' => 'Ana María García',      'documento_ci' => '6789012', 'fecha_nacimiento' => '2001-07-22', 'correo' => 'ana.garcia@mail.com',       'estado' => 'activo'],
            ['nombre_completo' => 'Pedro Ramírez Silva',   'documento_ci' => '7890123', 'fecha_nacimiento' => '1999-11-08', 'correo' => 'pedro.ramirez@mail.com',    'estado' => 'activo'],
            ['nombre_completo' => 'Lucía Fernández Díaz',  'documento_ci' => '8901234', 'fecha_nacimiento' => '2002-05-30', 'correo' => 'lucia.fernandez@mail.com',  'estado' => 'inactivo'],  // Inactivo - no puede inscribirse
            ['nombre_completo' => 'Carlos Benítez Meza',   'documento_ci' => '9012345', 'fecha_nacimiento' => '2000-09-14', 'correo' => 'carlos.benitez@mail.com',   'estado' => 'activo'],
        ];

        foreach ($alumnos as $data) {
            Alumno::create($data);
        }

        $this->command->info('✓ Datos iniciales cargados correctamente.');
        $this->command->info('  Usuario: admin@gestionpy.edu / Admin1234!');
        $this->command->info("  Curso obligatorio: '{$cursoPW->nombre}' (cupo: {$cursoPW->cupo_maximo} alumnos)");
        $this->command->info('  Profesores: 2 activos, 1 inactivo');
        $this->command->info('  Alumnos: 4 activos, 1 inactivo (no puede inscribirse)');
    }
}
