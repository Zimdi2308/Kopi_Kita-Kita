<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach ([
            ['Admin KopiKita', 'admin@kopikita.id', 'admin'],
            ['Kasir KopiKita', 'kasir@kopikita.id', 'kasir'],
            ['Dapur KopiKita', 'dapur@kopikita.id', 'dapur'],
        ] as [$name, $email, $role]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name, 'role' => $role, 'password' => 'password',
            ]);
        }

        $categories = [];
        foreach (['Kopi', 'Non-Coffee', 'Makanan'] as $name) {
            $categories[$name] = Category::firstOrCreate(['name' => $name]);
        }

        Supplier::firstOrCreate(['name' => 'Roastery Nusantara'], [
            'phone' => '081234567890', 'address' => 'Bandung, Jawa Barat',
        ]);

        $stockData = [
            ['Biji kopi Arabika', 'gr', 5000, 1000],
            ['Susu segar', 'ml', 12000, 2500],
            ['Gula aren', 'gr', 3000, 500],
            ['Matcha', 'gr', 1200, 250],
            ['Oat milk', 'ml', 3000, 500],
            ['Beras', 'gr', 10000, 2000],
            ['Ayam fillet', 'gr', 5000, 1000],
            ['Sambal matah', 'gr', 2000, 400],
        ];
        $ingredients = [];
        foreach ($stockData as [$name, $unit, $stock, $minimum]) {
            $ingredients[$name] = Ingredient::firstOrCreate(['name' => $name], [
                'unit' => $unit, 'stock' => $stock, 'min_stock' => $minimum,
            ]);
        }

        $menuRows = [
            ['Es Kopi Susu Gula Aren', 'Kopi', 22000, 'Espresso, susu segar, dan gula aren.', 'Biji kopi Arabika' => 18, 'Susu segar' => 150, 'Gula aren' => 15],
            ['Americano', 'Kopi', 18000, 'Espresso dengan air mineral.', 'Biji kopi Arabika' => 18],
            ['Matcha Oatmilk Latte', 'Non-Coffee', 29000, 'Matcha premium dengan oat milk.', 'Matcha' => 5, 'Oat milk' => 180],
            ['Rice Bowl Sambal Matah', 'Makanan', 32000, 'Nasi hangat dengan ayam dan sambal matah.', 'Beras' => 150, 'Ayam fillet' => 140, 'Sambal matah' => 25],
        ];
        foreach ($menuRows as $row) {
            [$name, $categoryName, $price, $description] = array_slice($row, 0, 4);
            $recipe = array_slice($row, 4, null, true);
            $menu = Menu::updateOrCreate(['name' => $name], [
                'category_id' => $categories[$categoryName]->id,
                'description' => $description, 'price' => $price, 'is_available' => true,
            ]);
            $sync = [];
            foreach ($recipe as $ingredientName => $qty) {
                $sync[$ingredients[$ingredientName]->id] = ['qty_needed' => $qty];
            }
            $menu->ingredients()->sync($sync);
        }

        for ($number = 1; $number <= 5; $number++) {
            $tableNumber = sprintf('%02d', $number);
            DiningTable::firstOrCreate(
                ['table_number' => $tableNumber],
                ['qr_token' => 'meja-'.$tableNumber.'-'.Str::lower(Str::random(8)), 'status' => 'available']
            );
        }
    }
}
