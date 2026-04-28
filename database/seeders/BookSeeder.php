<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Harry Potter and the Sorcerers Stone',
            'description' => 'The first book in the Harry Potter series.',
            'price' => 50000,
            'stock' => 50,
            'cover_photo' => 'harry_potter.jpg',
            'genre_id' => 1,
            'author_id' => 1
        ]);

        Book::create([
            'title' => 'The Lord of the Rings',
            'description' => 'A classic fantasy novel by J.R.R. Tolkien.',
            'price' => 60000,
            'stock' => 30,
            'cover_photo' => 'the_lord_of_the_rings.jpg',
            'genre_id' => 1,
            'author_id' => 2
        ]);

        Book::create([
            'title' => '1984',
            'description' => 'A dystopian novel by George Orwell.',
            'price' => 40000,
            'stock' => 39,
            'cover_photo' => '1984.jpg',
            'genre_id' => 2,
            'author_id' => 3
        ]);

        Book::create([
            'title' => 'The Hitchhikers Guide to the Galaxy',
            'description' => 'A comedy science fiction novel by Douglas Adams.',
            'price' => 30000,
            'stock' => 20,
            'cover_photo' => 'the_hitchhikers_guide_to_the_galaxy.jpg',
            'genre_id' => 3,
            'author_id' => 3
        ]);

        Book::create([
            'title' => 'The Hobbit',
            'description' => 'A fantasy novel by J.R.R. Tolkien.',
            'price' => 50000,
            'stock' => 50,
            'cover_photo' => 'the_hobbit.jpg',
            'genre_id' => 1,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'Rich Dad Poor Dad',
            'description' => 'A book about financial education and mindset',
            'price' => 60000,
            'stock' => 35,
            'cover_photo' => 'rich_dad_poor_dad.jpg',
            'genre_id' => 2,
            'author_id' => 5
        ]);

        Book::create([
            'title' => 'Deep Work',
            'description' => 'A book about focusing and achieving high productivity',
            'price' => 50000,
            'stock' => 25,
            'cover_photo' => 'deep_work.jpg',
            'genre_id' => 2,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'The Psychology of Money',
            'description' => 'A book about how people think about money',
            'price' => 45000,
            'stock' => 30,
            'cover_photo' => 'psychology_of_money.jpg',
            'genre_id' => 2,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'Think and Grow Rich',
            'description' => 'A classic book about success and wealth mindset',
            'price' => 52000,
            'stock' => 20,
            'cover_photo' => 'think_and_grow_rich.jpg',
            'genre_id' => 2,
            'author_id' => 5
        ]);

        Book::create([
            'title' => 'The Great Gatsby',
            'description' => 'A novel set in the roaring twenties',
            'price' => 69000,
            'stock' => 10,
            'cover_photo' => 'great_gatsby.jpg',
            'genre_id' => 1,
            'author_id' => 1
        ]);

        Book::create([
            'title' => 'Atomic Habits',
            'description' => 'A book about building good habits and breaking bad ones',
            'price' => 55000,
            'stock' => 40,
            'cover_photo' => 'atomic_habits.jpg',
            'genre_id' => 2,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'belajar inggris',
            'description' => 'ayok kita belajar bahasa inggris',
            'price' => 65000,
            'stock' => 50,
            'cover_photo' => 'bhs_inggris.jpg',
            'genre_id' => 3,
            'author_id' => 2
        ]);
    }
}