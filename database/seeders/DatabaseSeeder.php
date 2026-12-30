<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['food fast', 'fast-food', 1],
            ['Food', 'food', 2],
            ['Juice', 'juice', 3],
        ] as [$name, $slug, $sortOrder]) {
            $category = Category::query()->firstOrCreate(['slug' => $slug], ['name' => $name]);
            $category->update(['sort_order' => $sortOrder]);
        }

        $items = [
            ['Plat 1', 140, 'food princiapl/1720077646561-6bbb894d-3f58-4eb7-90b6-42c3b410ee25.jpg', 'food', 5],
            ['Plat 2', 80, 'food princiapl/download.jpg', 'food', 4],
            ['Plat 1', 140, 'food princiapl/images (1).jpg', 'food', 5],
            ['Plat 2', 77, 'food princiapl/images (10).jpg', 'food', 4],
            ['Plat 1', 100, 'food princiapl/images (2).jpg', 'food', 4],
            ['Plat 2', 15, 'food princiapl/images (3).jpg', 'food', 5],
            ['Plat 3', 156, 'food princiapl/images (4).jpg', 'food', 5],
            ['Produit 1', 200, 'food princiapl/images (5).jpg', 'food', 5],
            ['Produit 1', 99, 'food princiapl/images (6).jpg', 'food', 4],
            ['Produit 1', 150, 'food princiapl/images (7).jpg', 'food', 5],
            ['Produit 1', 111, 'food princiapl/images (8).jpg', 'food', 4],
            ['Produit 1', 99, 'food princiapl/images (9).jpg', 'food', 4],
            ['Plat 1', 10, 'fast food/download (2).jpg', 'fast-food', 5],
            ['Plat 2', 10, 'fast food/images (10).jpg', 'fast-food', 4],
            ['Plat 3', 14, 'fast food/images (11).jpg', 'fast-food', 3],
            ['Plat 4', 14, 'fast food/images (12).jpg', 'fast-food', 4],
            ['Plat 5', 40, 'fast food/images (13).jpg', 'fast-food', 5],
            ['Plat 6', 20, 'fast food/images (14).jpg', 'fast-food', 4],
            ['Plat 1', 15, 'fast food/images (15).jpg', 'fast-food', 4, false],
            ['J_Orange', 20, 'juice and/download (1).jpg', 'juice', 5],
            ['J_Barba', 17, 'juice and/download.jpg', 'juice', 5],
            ['J_Carottes', 14, 'juice and/images (2).jpg', 'juice', 5],
            ['J_Citron', 15, 'juice and/images (3).jpg', 'juice', 5],
            ['J_Avoga', 9, 'juice and/images (5).jpg', 'juice', 4],
            ['J_Pomme', 6, 'juice and/images (6).jpg', 'juice', 4],
            ['J_Pasteque', 1, 'juice and/images (8).jpg', 'juice', 3],
            ['J_Ananas', 10, 'juice and/images (9).jpg', 'juice', 4],
        ];

        foreach ($items as $item) {
            [$name, $price, $image, $category, $rating] = $item;

            MenuItem::query()->firstOrCreate(
                ['image' => 'image/'.$image],
                [
                    'name' => $name,
                    'description' => null,
                    'price' => $price,
                    'category' => $category,
                    'rating' => $rating,
                    'has_detail_wrapper' => $item[5] ?? true,
                ],
            );
        }
    }
}
