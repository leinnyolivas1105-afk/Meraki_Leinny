<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Client::create([
            'name' => 'Cliente Ejemplo 1',
            'last_name' => 'Apellido 1',
            'phone' => '123456789',
            'birthday' => '1990-01-01',
        ]);

        \App\Models\Client::create([
            'name' => 'Cliente Ejemplo 2',
            'last_name' => 'Apellido 2',
            'phone' => '987654321',
            'birthday' => '1992-05-15',
        ]);

        \App\Models\Promotion::create([
            'title' => 'Promoción Laravel',
            'description' => 'Descuento especial en Laravel',
            'discount_percentage' => 20,
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
        ]);

        \App\Models\Promotion::create([
            'title' => 'Promoción React',
            'description' => 'Oferta en React',
            'discount_percentage' => 15,
            'start_date' => '2024-02-01',
            'end_date' => '2024-11-30',
        ]);
    }
}
