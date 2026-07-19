<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'publisher' => 'Charles Scribner\'s Sons',
            'year' => 1925,
            'cover_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSqVTHtRYljgjLgiBMmJgl86NOoPRmfe1CS2uJ61A4skA0nc1eBE9mLfRWU&s=10',
            'description' => 'A novel set in the Jazz Age that tells the story of Jay Gatsby and his unrequited love for Daisy Buchanan.',
            'category' => 'Fiction',
            'language' => 'English',
        ]);

        Book::create([
            'title' => '1984',
            'author' => 'George Orwell',
            'publisher' => 'Secker & Warburg',
            'year' => 1949,
            'cover_image' => 'https://covers.openlibrary.org/b/id/7222246-L.jpg',
            'description' => 'A dystopian novel exploring surveillance, propaganda, and totalitarianism in a future society.',
            'category' => 'Dystopian',
            'language' => 'English',
        ]);

        Book::create([
            'title' => 'To Kill a Mockingbird',
            'author' => 'Harper Lee',
            'publisher' => 'J. B. Lippincott & Co.',
            'year' => 1960,
            'cover_image' => 'https://covers.openlibrary.org/b/id/13335097-L.jpg',
            'description' => 'A novel about racial injustice and moral growth in the American South, seen through the eyes of Scout Finch.',
            'category' => 'Classic',
            'language' => 'English',
        ]);

        Book::create([
            'title' => 'A Brief History of Time',
            'author' => 'Stephen Hawking',
            'publisher' => 'Bantam Books',
            'year' => 1988,
            'cover_image' => 'https://covers.openlibrary.org/b/id/8739281-L.jpg',
            'description' => 'A popular science book that explains cosmology, black holes, and the nature of time for general readers.',
            'category' => 'Science',
            'language' => 'English',
        ]);

        Book::create([
            'title' => 'The Alchemist',
            'author' => 'Paulo Coelho',
            'publisher' => 'HarperTorch',
            'year' => 1988,
            'cover_image' => 'https://covers.openlibrary.org/b/id/10023136-L.jpg',
            'description' => 'A philosophical novel about a shepherd named Santiago who travels in search of a worldly treasure and finds spiritual wisdom.',
            'category' => 'Philosophical Fiction',
            'language' => 'English',
        ]);

        Book::create([
            'title' => 'The Hobbit',
            'author' => 'J. R. R. Tolkien',
            'publisher' => 'George Allen & Unwin',
            'year' => 1937,
            'cover_image' => 'https://covers.openlibrary.org/b/id/9255560-L.jpg',
            'description' => 'A fantasy adventure about Bilbo Baggins, who joins a quest to reclaim a lost dwarf kingdom from a dragon.',
            'category' => 'Fantasy',
            'language' => 'English',
        ]);
    }
}
