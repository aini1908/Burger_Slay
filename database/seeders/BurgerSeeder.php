<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BurgerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menus')->insert([
            [
                'nama_menu' => 'Beef Burger Deluxe',
                'gambar_menu' => 'beef_burger_deluxe.png',
                'harga_menu' => 30000
            ],
            [
                'nama_menu' => 'Chicken Burger Classic',
                'gambar_menu' => 'chicken_burger_classic.png',
                'harga_menu' => 25000
            ],
            [
                'nama_menu' => 'Veggie Burger Supreme',
                'gambar_menu' => 'veggie_burger_supreme.png',
                'harga_menu' => 20000
            ],
            [
                'nama_menu' => 'Cheese Burger Special',
                'gambar_menu' => 'cheese_burger_special.png',
                'harga_menu' => 28000
            ],
            [
                'nama_menu' => 'Fish Burger Delight',
                'gambar_menu' => 'fish_burger_delight.png',
                'harga_menu' => 27000
            ],
            [
                'nama_menu' => 'Bacon Burger Supreme',
                'gambar_menu' => 'bacon_burger_supreme.png',
                'harga_menu' => 32000
            ],
            [
                'nama_menu' => 'Mushroom Burger Classic',
                'gambar_menu' => 'mushroom_swiss_burger.png',
                'harga_menu' => 28000
            ],
            [
                'nama_menu' => 'Spicy Jalapeno Burger',
                'gambar_menu' => 'spicy_jalapeno_burger.png',
                'harga_menu' => 31000
            ],
            [
                'nama_menu' => 'BBQ Burger Bliss',
                'gambar_menu' => 'bbq_burger_bliss.png',
                'harga_menu' => 29000
            ],
            [
                'nama_menu' => 'Double Decker Burger',
                'gambar_menu' => 'double_decker_burger.png',
                'harga_menu' => 35000
            ]
        ]);
    }
}