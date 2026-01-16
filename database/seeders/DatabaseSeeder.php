<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Tour::insert([
            'title'=>'Тур по китаю',
            'date'=>'2026-01-01',
            'price'=>'1200',
            'image'=>'resources/images/tour1.jpg',
        ]);

        Tour::insert([
            'title'=>'Тур по Франции',
            'date'=>'2026-01-06',
            'price'=>'1900',
            'image'=>'resources/images/tour2.jpg',
        ]);

        Tour::insert([
            'title'=>'Тур по Британии',
            'date'=>'2026-01-03',
            'price'=>'2300',
            'image'=>'resources/images/tour3.jpg',
        ]);

        Tour::insert([
            'title'=>'Тур по Британии',
            'date'=>'2026-01-03',
            'price'=>'2300',
            'image'=>'resources/images/tour4.jpg',
        ]);

        Tour::insert([
            'title'=>'Тур по Британии',
            'date'=>'2026-01-03',
            'price'=>'2300',
            'image'=>'resources/images/tour5.jpg',
        ]);

        Tour::insert([
            'title'=>'Тур по Британии',
            'date'=>'2026-01-03',
            'price'=>'2300',
            'image'=>'resources/images/tour6.jpg',
        ]);


        User::factory()->create([
            'name' => 'admin',
            'middlename' => 'admin ',
            'lastname' => 'admin ',

            'tel' => '8 999 999 99 99',
            
            'email' => 'admin@example.com',
            'login' => 'admin',

            'password' => Hash::make('administrator'),
            'role'=>'admin',
        ]);
    }
}
