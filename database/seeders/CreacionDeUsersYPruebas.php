<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class CreacionDeUsersYPruebas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ====================================================================
        // REQUERIDO: Inserción en la tabla 'users' para el Login de Breeze
        // ====================================================================
        DB::table('users')->insert([
            [
                'name' => 'Admin General',
                'email' => 'admin@portal.com',
                'password' => Hash::make('admin123'), // Contraseña: admin123
                'role' => 'admin',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Carlos Loredo (Editor)',
                'email' => 'editor@portal.com',
                'password' => Hash::make('editor123'), // Contraseña: editor123
                'role' => 'editor',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        // ====================================================================
        // Estructura Relacional Interna (Tu código base funcionando)
        // ====================================================================

        // 1. Insertar un registro de prueba en la tabla de editores
        $editorId = DB::table('editors')->insertGetId([
            'publicName' => 'Carlos Loredo',
            'loginName' => 'carlos_editor',
            'passLogin' => Hash::make('password123'),
            'email' => 'editor@portal.com' // Unificado con su cuenta de login
        ]);

        // 2. Insertar un registro de prueba en la tabla de administradores
        $adminId = DB::table('administrators')->insertGetId([
            'loginName' => 'admin_general',
            'passLogin' => Hash::make('admin123'),
            'email' => 'admin@portal.com' // Unificado con su cuenta de login
        ]);

        // 3. Crear propuestas de contenido (TableContent) con diferentes fechas
        $contentId1 = DB::table('tablecontent')->insertGetId([
            'idEditor' => $editorId,
            'archive' => 'propuesta_economia_01.pdf',
            'dateData' => Carbon::now()->subDays(5),
            'slogan' => 'Incremento del 5% en las exportaciones locales durante el primer trimestre',
            'version' => 1.0
        ]);

        $contentId2 = DB::table('tablecontent')->insertGetId([
            'idEditor' => $editorId,
            'archive' => 'propuesta_clima_02.pdf',
            'dateData' => Carbon::now()->subDays(2),
            'slogan' => 'Pronóstico de lluvias intensas debido al frente frío número 42',
            'version' => 1.1
        ]);

        // 4. Crear las revisiones aprobadas por el administrador (PublicationReview)
        $reviewId1 = DB::table('publication_reviews')->insertGetId([
            'idContent' => $contentId1,
            'idAdmin' => $adminId,
            'dateReview' => Carbon::now()->subDays(4),
            'archiveChecked' => 'propuesta_economia_01_rev.pdf',
            'approve' => true,
            'comments' => 'Aprobado para su publicación inmediata.'
        ]);

        $reviewId2 = DB::table('publication_reviews')->insertGetId([
            'idContent' => $contentId2,
            'idAdmin' => $adminId,
            'dateReview' => Carbon::now()->subDays(1),
            'archiveChecked' => null,
            'approve' => true,
            'comments' => 'Datos correctos. Publicar en sección de contingencias.'
        ]);

        // 5. Insertar los registros finales en la tabla de publicaciones (Publications)
        DB::table('publications')->insert([
            [
                'idReview' => $reviewId1,
                'datePublished' => Carbon::now()->subDays(4)
            ],
            [
                'idReview' => $reviewId2,
                'datePublished' => Carbon::now()->subDays(1)
            ]
        ]);
    }
}
