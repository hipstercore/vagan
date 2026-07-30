<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::findOrCreate('admin');
        Role::findOrCreate('seller');

        Store::create([
            'name' => 'Оптика на Ленина',
            'address' => 'ул. Ленина, 1',
        ]);

        $products = [
            ['sku' => 'FR-001', 'name' => 'Оправа Ray-Ban RB5154', 'type' => 'Оправы'],
            ['sku' => 'FR-002', 'name' => 'Оправа Rodenstock R7101', 'type' => 'Оправы'],
            ['sku' => 'SG-001', 'name' => 'Очки Ray-Ban Aviator', 'type' => 'Солнцезащитные очки'],
            ['sku' => 'SG-002', 'name' => 'Очки Polaroid PLD', 'type' => 'Солнцезащитные очки'],
            ['sku' => 'LN-001', 'name' => 'Линза Essilor 1.5 однофокальная', 'type' => 'Линзы очковые'],
            ['sku' => 'LN-002', 'name' => 'Линза Zeiss 1.6 с просветлением', 'type' => 'Линзы очковые'],
            ['sku' => 'CL-001', 'name' => 'Контактные линзы Acuvue Oasys (30 шт.)', 'type' => 'Контактные линзы'],
            ['sku' => 'CL-002', 'name' => 'Раствор для линз Opti-Free 355 мл', 'type' => 'Аксессуары'],
            ['sku' => 'AC-001', 'name' => 'Футляр для очков', 'type' => 'Аксессуары'],
            ['sku' => 'AC-002', 'name' => 'Салфетка для протирки линз', 'type' => 'Аксессуары'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
