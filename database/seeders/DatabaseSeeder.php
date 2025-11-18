<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        $section=[

            [
                'id'=>1,
                'name'=>'اليكترونيات',
                'image'=>'Samsung-Galaxy-Z-Fold7-3.jpg',  
                'description'=>'qqqqqq',  
            ],
            [
                'id'=>2,
                'name'=>' ساعات ',
                'image'=>'12.jpg',  
                'description'=>'rrrrrrr',  
            ],
            [
                'id'=>3,
                'name'=>' مفروشات ',
                'image'=>'45.jpg',  
                'description'=>'ffffff',  
            ],
            [
                'id'=>4,
                'name'=>' ملابس ',
                'image'=>'123.jpg',  
                'description'=>'aaaa',  
            ],
            [
                'id'=>5,
                'name'=>'  مأكولات  ',
                'image'=>'news-bg-2.jpg', 
                'description'=>'ssss',   
            ],
        ];

        DB::table('sections')->upsert($section, ['id'], ['name', 'description', 'image']);


//==========================================================
//products

 $product=[

            [
                'id'=>1,
                'name'=>' موبايلات ',
                'image'=>'Samsung-Galaxy-Z-Fold7-3.jpg',  
                'price'=>'23323' ,
                'count'=>'12',
                'section_id'=>' 1 ',
                'description'=>'qqqqqq',  
            ],
            [
                'id'=>2,
                'name'=>' ساعات جلاكسي ',
                'image'=>'12.jpg',  
                'price'=>'23323' ,
                'count'=>'12',
                'section_id'=>' 2 ',
                'description'=>'rrrrrrr',  
            ],
            [
                'id'=>3,
                'name'=>' بطنيه ',
                'image'=>'45.jpg',  
                'price'=>'23323' ,
                'count'=>'12',
                'section_id'=>' 3 ',
                'description'=>'ffffff',  
            ],
            [
                'id'=>4,
                'name'=>' قميص ',
                'image'=>'123.jpg',
                'price'=>'23323' ,
                'count'=>'12',
                'section_id'=>' 4 ',  
                'description'=>'aaaa',  
            ],
            [
                'id'=>5,
                'name'=>'  اكل  ',
                'image'=>'news-bg-2.jpg',
                'price'=>'23323' ,
                'count'=>'12',
                'section_id'=>' 5 ',
                'description'=>'ssss',   
            ],
        ];

        DB::table('products')->upsert($product, ['id'], 
        ['name', 'description', 'image' ,'price' ,'count','section_id']);




        
    }
}
