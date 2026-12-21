<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void 
{ 
    Movie::firstOrCreate(
        ['title' => 'Interstellar'], // Attributes to search by
        [
            'year' => 2014,
            'director' => 'Christopher Nolan',
        ] // Additional attributes to fill if created
    ); 
}

}
