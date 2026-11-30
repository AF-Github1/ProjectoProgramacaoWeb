<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Specification;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $specifications = Specification::all();
        $categories = Category::all();
        $warehouses = Location::warehouses()->get();

        if ($specifications->isEmpty() || $categories->isEmpty() || $warehouses->isEmpty()) {
            return;
        }

        for ($i = 0; $i < 80; $i++) {
            $spec = $specifications[$i % $specifications->count()];
            $category = $categories[$i % $categories->count()];
            $warehouse = $warehouses[$i % $warehouses->count()];

            Equipment::factory()->create([
                'cat_code' => $spec->cat_code,
                'id_category' => $category->id_category,
                'id_location' => $warehouse->id_location,
            ]);
        }
    }
}
