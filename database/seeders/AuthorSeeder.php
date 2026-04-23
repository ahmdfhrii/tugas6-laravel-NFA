<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::create([
            'name' => 'J.K. Rowling',
            'photo' => 'jk_rowling.jpg',
            'bio' => 'British author...'
        ]);

        Author::create([
            'name' => 'George R.R',
            'photo' => 'george-martin.jpg',
            'bio' => 'American novelist...'
        ]);

        Author::create([
            'name' => 'Issac Asimov',
            'photo' => 'issac-asimov.jpg',
            'bio' => 'American author...'
        ]);

        Author::create([
            'name' => 'Ahmad',
            'photo' => 'ahmad.jpg',
            'bio' => 'aku ahmad yang sangat genius'
        ]);

        Author::create([
            'name' => 'Fachri',
            'photo' => 'fachri.jpg',
            'bio' => 'aku lebih genius dari ahmad'
        ]);

        Author::create([
            'name' => 'asep',
            'photo' => 'asep.jpg',
            'bio' => 'aku asep'
        ]);

        Author::create([
            'name' => 'dudung',
            'photo' => 'dudung.jpg',
            'bio' => 'aku dudung'
        ]);

        Author::create([
            'name' => 'yanto',
            'photo' => 'yanto.jpg',
            'bio' => 'aku yanto'
        ]);
    }
}