<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Piante da interno',
            'Piante da esterno',
            'Piante grasse e succulente',
            'Piante tropicali',
            'Piante aromatiche',
            'Vasi, terricci e cura',
        ];

        foreach ($categories as $categoryName) {
            Category::firstOrCreate([
                'name' => $categoryName,
            ]);
        }
    }
}