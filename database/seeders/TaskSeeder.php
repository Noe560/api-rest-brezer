<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener usuarios
        $user1 = User::where('email', 'test@example.com')->first();
        $user2 = User::where('email', 'juan@example.com')->first();

        if ($user1) {
            // Tareas para usuario 1
            Task::create([
                'user_id' => $user1->id,
                'title' => 'Completar proyecto Laravel',
                'description' => 'Terminar el proyecto de API REST con Laravel Breeze',
                'status' => 'in_progress',
            ]);

            Task::create([
                'user_id' => $user1->id,
                'title' => 'Revisar documentación de Sanctum',
                'description' => 'Estudiar la documentación oficial de Laravel Sanctum',
                'status' => 'pending',
            ]);

            Task::create([
                'user_id' => $user1->id,
                'title' => 'Ejecutar pruebas en Postman',
                'description' => 'Completar todas las pruebas de la colección de Postman',
                'status' => 'pending',
            ]);

            Task::create([
                'user_id' => $user1->id,
                'title' => 'Preparar entregables',
                'description' => 'Generar PDF con evidencias y preparar el informe técnico',
                'status' => 'pending',
            ]);

            Task::create([
                'user_id' => $user1->id,
                'title' => 'Configurar base de datos',
                'description' => 'Base de datos SQLite configurada y funcionando',
                'status' => 'completed',
            ]);
        }

        if ($user2) {
            // Tareas para usuario 2
            Task::create([
                'user_id' => $user2->id,
                'title' => 'Estudiar APIs REST',
                'description' => 'Repasar conceptos de APIs REST y mejores prácticas',
                'status' => 'in_progress',
            ]);

            Task::create([
                'user_id' => $user2->id,
                'title' => 'Practicar con Postman',
                'description' => 'Familiarizarse con las herramientas de testing en Postman',
                'status' => 'pending',
            ]);
        }
    }
}
