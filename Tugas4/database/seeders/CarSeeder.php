<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('car')->insert([
            [
                'merk' => 'Toyota',
                'model' => 'Corolla',
                'color' => 'Red',
                'year' => 2020,

            ],
            [
                'merk' => 'Honda',
                'model' => 'Civic',
                'color' => 'Blue',
                'year' => 2019,

            ],
        ]);
    }
}
