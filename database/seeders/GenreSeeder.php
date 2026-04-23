<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            [
                'name' => 'Fiction',
                'description' => 'A literary work based on facts and real events'
            ],
            [
                'name' => 'Non-Fiction',
                'description' => 'A literary work based on the imagination and not necessarily on fact'
            ],
            [
                'name' => 'Science Fiction',
                'description' => 'A genre that deals with imaginative and futuristic concepts.'
            ],
            [
                'name' => 'Romance',
                'description' => 'A genre focused on love and relationships'
            ],
            [
                'name' => 'Thriller',
                'description' => 'A genre with suspense, tension, and unexpected twists'
            ]
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}