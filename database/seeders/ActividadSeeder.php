<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Actividad;
use Illuminate\Support\Facades\Hash;

class ActividadSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::firstOrCreate(
            ['email' => 'prueba@example.com'],
            [
                'name' => 'Usuario prueba',
                'password' => Hash::make('Prueba1234')
            ]
        );

        Actividad::firstOrCreate(
            ['titulo' => 'Partido de futbol'],
            [
                'usuario_id' => $usuario->id,
                'descripcion' => 'Partido entre amigos',
                'fecha' => '2026-12-12',
                'hora' => '17:00',
                'precio' => 5,
                'lugar' => 'Zaragoza',
                'plazas_totales' => 10
            ]
        );

        Actividad::firstOrCreate(
            ['titulo' => 'Ruta de senderismo'],
            [
                'usuario_id' => $usuario->id,
                'descripcion' => 'Ruta en grupo por la naturaleza',
                'fecha' => '2026-12-13',
                'hora' => '09:00',
                'precio' => 0,
                'lugar' => 'Moncayo',
                'plazas_totales' => 15
            ]
        );

        Actividad::firstOrCreate(
            ['titulo' => 'Partido de padel'],
            [
                'usuario_id' => $usuario->id,
                'descripcion' => 'Partido para principiantes',
                'fecha' => '2026-12-15',
                'hora' => '18:00',
                'precio' => 8,
                'lugar' => 'Zaragoza',
                'plazas_totales' => 4
            ]
        );
    }
}