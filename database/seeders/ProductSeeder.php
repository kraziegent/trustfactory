<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = ['Apparel', 'Electronics', 'Home', 'Outdoor'];
        $brands = ['Acme', 'Stellar', 'Nova', 'Pioneer'];

        $categoryIds = collect($categories)->map(function($name) {
            return Category::firstOrCreate(['name' => $name])->id;
        })->toArray();

        $brandIds = collect($brands)->map(function($name) {
            return Brand::firstOrCreate(['name' => $name])->id;
        })->toArray();

        Product::factory()->count(40)->create()->each(function($p, $i) use ($categoryIds, $brandIds) {
            // set primary image sometimes
            if ($i % 3 === 0) {
                $p->image = '/images/sample-' . ($i % 5 + 1) . '.jpg';
            }

            // images array (include primary image plus extras)
            $images = [];
            if ($p->image) $images[] = $p->image;
            // add a couple of additional sample images
            $images[] = '/images/sample-' . (($i + 1) % 5 + 1) . '.jpg';
            $images[] = '/images/sample-' . (($i + 2) % 5 + 1) . '.jpg';
            $p->images = $images;

            // simple details payload
            $p->details = [
                'sizes' => ['S','M','L'],
                'colors' => ['Red','Blue','Green'],
            ];

            $p->category_id = $categoryIds[array_rand($categoryIds)];
            $p->brand_id = $brandIds[array_rand($brandIds)];
            $p->save();
        });
    }
}
