<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Ceviche de Camarón',
                'description' => 'Camarón fresco marinado en limón con cebolla morada, cilantro y ají.',
                'price' => 12.50,
                'category' => 'entradas',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/ceviche/640/480',
            ],
            [
                'name' => 'Tacos de Atún Sellado',
                'description' => 'Atún sellado en costra de sésamo, guacamole y salsa ponzu.',
                'price' => 14.00,
                'category' => 'entradas',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/tacosatun/640/480',
            ],
            [
                'name' => 'Risotto de Hongos Silvestres',
                'description' => 'Arroz arborio cremoso con mezcla de hongos y parmesano curado.',
                'price' => 22.00,
                'category' => 'platos_fuertes',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/risotto/640/480',
            ],
            [
                'name' => 'Lomo Saltado Fusión',
                'description' => 'Lomo de res salteado al wok con vegetales, papas fritas y arroz.',
                'price' => 26.50,
                'category' => 'platos_fuertes',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/lomosaltado/640/480',
            ],
            [
                'name' => 'Salmón en Costra de Miso',
                'description' => 'Filete de salmón glaseado con miso, puré de camote y ejotes salteados.',
                'price' => 28.00,
                'category' => 'platos_fuertes',
                'is_available' => false,
                'image_url' => 'https://picsum.photos/seed/salmonmiso/640/480',
            ],
            [
                'name' => 'Tres Leches de Maracuyá',
                'description' => 'Bizcocho húmedo bañado en tres leches con toque de maracuyá.',
                'price' => 8.50,
                'category' => 'postres',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/tresleches/640/480',
            ],
            [
                'name' => 'Volcán de Chocolate',
                'description' => 'Bizcocho tibio de chocolate con centro líquido y helado de vainilla.',
                'price' => 9.00,
                'category' => 'postres',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/volcanchocolate/640/480',
            ],
            [
                'name' => 'Limonada de Coco',
                'description' => 'Limonada refrescante con leche de coco y hierbabuena.',
                'price' => 5.50,
                'category' => 'bebidas',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/limonadacoco/640/480',
            ],
            [
                'name' => 'Copa de Vino Tinto de la Casa',
                'description' => 'Selección de la casa, cuerpo medio, notas frutales.',
                'price' => 7.00,
                'category' => 'bebidas',
                'is_available' => true,
                'image_url' => 'https://picsum.photos/seed/vinotinto/640/480',
            ],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }

        MenuItem::factory(10)->create();
    }
}
