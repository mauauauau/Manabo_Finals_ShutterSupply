<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Cameras',
            'Lens Filters & Attachments',
            'Lenses & Optics',
            'Lighting & Modifiers',
            'Support, Stabilization & Rigging',
            'Power, Storage & Connectivity',
            'Carrying, Studio & Maintenance',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'name' => $category,
            ]);
        }
    }
}
