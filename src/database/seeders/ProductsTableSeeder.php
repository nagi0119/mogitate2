<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        $product1 = Product::create([
            'name' => 'キウイ',
            'price' => 800,
            'image' => 'kiwi.png',
            'description' => '爽やかな甘みとほどよい酸味が楽しめるキウイです。',
        ]);
        $product1->seasons()->attach([3, 4]);

        $product2 = Product::create([
            'name' => 'ストロベリー',
            'price' => 1200,
            'image' => 'strawberry.png',
            'description' => '甘酸っぱくてジューシーないちごです。',
        ]);
        $product2->seasons()->attach([1]);

        $product3 = Product::create([
            'name' => 'オレンジ',
            'price' => 850,
            'image' => 'orange.png',
            'description' => 'みずみずしくて香りのよいオレンジです。',
        ]);
        $product3->seasons()->attach([4]);

        $product4 = Product::create([
            'name' => 'スイカ',
            'price' => 1500,
            'image' => 'watermelon.png',
            'description' => '夏にぴったりの甘くて大きなスイカです。',
        ]);
        $product4->seasons()->attach([2]);

        $product5 = Product::create([
            'name' => 'ピーチ',
            'price' => 1000,
            'image' => 'peach.png',
            'description' => 'やわらかく甘い香りが広がる桃です。',
        ]);
        $product5->seasons()->attach([2]);

        $product6 = Product::create([
            'name' => 'シャインマスカット',
            'price' => 1400,
            'image' => 'muscat.png',
            'description' => '上品な甘さとパリッとした食感が特徴です。',
        ]);
        $product6->seasons()->attach([2, 3]);

        $product7 = Product::create([
            'name' => 'パイナップル',
            'price' => 950,
            'image' => 'pineapple.png',
            'description' => '甘みと酸味のバランスがよいパイナップルです。',
        ]);
        $product7->seasons()->attach([1, 2]);

        $product8 = Product::create([
            'name' => 'ぶどう',
            'price' => 1100,
            'image' => 'grape.png',
            'description' => 'みずみずしく濃い甘みのぶどうです。',
        ]);
        $product8->seasons()->attach([2, 3]);

        $product9 = Product::create([
            'name' => 'バナナ',
            'price' => 600,
            'image' => 'banana.png',
            'description' => '手軽に食べられる定番フルーツです。',
        ]);
        $product9->seasons()->attach([2]);

        $product10 = Product::create([
            'name' => 'メロン',
            'price' => 2000,
            'image' => 'melon.png',
            'description' => '芳醇な香りととろける甘さが魅力のメロンです。',
        ]);
        $product10->seasons()->attach([1, 2]);
    }
}
