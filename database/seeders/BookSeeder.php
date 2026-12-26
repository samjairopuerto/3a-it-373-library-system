<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    // Real, well-known books. The cover art in public/images/covers is original
    // artwork generated for this project, named after the book's slug.
    public function run(): void
    {
        $books = [
            ['Pride and Prejudice', 'Jane Austen', 1813, 'Fiction'],
            ['Jane Eyre', 'Charlotte Brontë', 1847, 'Fiction'],
            ['Frankenstein', 'Mary Shelley', 1818, 'Fiction'],
            ['Moby-Dick', 'Herman Melville', 1851, 'Fiction'],
            ['The Great Gatsby', 'F. Scott Fitzgerald', 1925, 'Fiction'],
            ['The Hobbit', 'J.R.R. Tolkien', 1937, 'Fiction'],
            ['Animal Farm', 'George Orwell', 1945, 'Fiction'],
            ['1984', 'George Orwell', 1949, 'Fiction'],
            ['To Kill a Mockingbird', 'Harper Lee', 1960, 'Fiction'],
            ['The Alchemist', 'Paulo Coelho', 1988, 'Fiction'],
            ['Noli Me Tangere', 'Jose Rizal', 1887, 'Filipiniana'],
            ['El Filibusterismo', 'Jose Rizal', 1891, 'Filipiniana'],
            ['Florante at Laura', 'Francisco Balagtas', 1838, 'Filipiniana'],
            ['Mga Ibong Mandaragit', 'Amado V. Hernandez', 1969, 'Filipiniana'],
            ['Dekada \'70', 'Lualhati Bautista', 1983, 'Filipiniana'],
            ['Po-on', 'F. Sionil José', 1984, 'Filipiniana'],
            ['Ang Mga Kuko ng Liwanag', 'Edgardo M. Reyes', 1986, 'Filipiniana'],
            ['On the Origin of Species', 'Charles Darwin', 1859, 'Science'],
            ['Silent Spring', 'Rachel Carson', 1962, 'Science'],
            ['The Selfish Gene', 'Richard Dawkins', 1976, 'Science'],
            ['Cosmos', 'Carl Sagan', 1980, 'Science'],
            ['A Brief History of Time', 'Stephen Hawking', 1988, 'Science'],
            ['The Pragmatic Programmer', 'Andrew Hunt and David Thomas', 1999, 'Technology'],
            ['Design Patterns', 'Erich Gamma et al.', 1994, 'Technology'],
            ['Introduction to Algorithms', 'Thomas H. Cormen et al.', 1990, 'Technology'],
            ['Clean Code', 'Robert C. Martin', 2008, 'Technology'],
            ['Eloquent JavaScript', 'Marijn Haverbeke', 2011, 'Technology'],
            ['The Diary of a Young Girl', 'Anne Frank', 1947, 'History'],
            ['Guns, Germs, and Steel', 'Jared Diamond', 1997, 'History'],
            ['Sapiens', 'Yuval Noah Harari', 2011, 'History'],
            ['Roget\'s Thesaurus', 'Peter Mark Roget', 1852, 'Reference'],
            ['The Chicago Manual of Style', 'University of Chicago Press', 1906, 'Reference'],
            ['The Elements of Style', 'William Strunk Jr. and E. B. White', 1959, 'Reference'],
            ['The Little Prince', 'Antoine de Saint-Exupéry', 1943, 'Children\'s'],
            ['Alice\'s Adventures in Wonderland', 'Lewis Carroll', 1865, 'Children\'s'],
            ['Charlotte\'s Web', 'E. B. White', 1952, 'Children\'s'],
            ['Charlie and the Chocolate Factory', 'Roald Dahl', 1964, 'Children\'s'],
            ['Matilda', 'Roald Dahl', 1988, 'Children\'s'],
            ['Holes', 'Louis Sachar', 1998, 'Children\'s'],
            ['Wonder', 'R. J. Palacio', 2012, 'Children\'s'],
            ['Diary of a Wimpy Kid', 'Jeff Kinney', 2007, 'Children\'s'],
            ['Anne of Green Gables', 'L. M. Montgomery', 1908, 'Children\'s'],
            ['Little Women', 'Louisa May Alcott', 1868, 'Children\'s'],
            ['Atomic Habits', 'James Clear', 2018, 'Self-Help'],
            ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 1997, 'Self-Help'],
            ['The 7 Habits of Highly Effective People', 'Stephen R. Covey', 1989, 'Self-Help'],
            ['The Catcher in the Rye', 'J. D. Salinger', 1951, 'Fiction'],
            ['Lord of the Flies', 'William Golding', 1954, 'Fiction'],
            ['Dune', 'Frank Herbert', 1965, 'Fiction'],
            ['Ender\'s Game', 'Orson Scott Card', 1985, 'Fiction'],
            ['The Da Vinci Code', 'Dan Brown', 2003, 'Fiction'],
            ['The Lion, the Witch and the Wardrobe', 'C. S. Lewis', 1950, 'Fantasy'],
            ['The Fellowship of the Ring', 'J.R.R. Tolkien', 1954, 'Fantasy'],
            ['A Game of Thrones', 'George R. R. Martin', 1996, 'Fantasy'],
            ['Harry Potter and the Philosopher\'s Stone', 'J. K. Rowling', 1997, 'Fantasy'],
            ['Harry Potter and the Chamber of Secrets', 'J. K. Rowling', 1998, 'Fantasy'],
            ['Harry Potter and the Prisoner of Azkaban', 'J. K. Rowling', 1999, 'Fantasy'],
            ['Harry Potter and the Goblet of Fire', 'J. K. Rowling', 2000, 'Fantasy'],
            ['Harry Potter and the Order of the Phoenix', 'J. K. Rowling', 2003, 'Fantasy'],
            ['Harry Potter and the Half-Blood Prince', 'J. K. Rowling', 2005, 'Fantasy'],
            ['Harry Potter and the Deathly Hallows', 'J. K. Rowling', 2007, 'Fantasy'],
            ['Percy Jackson: The Lightning Thief', 'Rick Riordan', 2005, 'Fantasy'],
            ['Percy Jackson: The Sea of Monsters', 'Rick Riordan', 2006, 'Fantasy'],
            ['Percy Jackson: The Titan\'s Curse', 'Rick Riordan', 2007, 'Fantasy'],
            ['Percy Jackson: The Battle of the Labyrinth', 'Rick Riordan', 2008, 'Fantasy'],
            ['Percy Jackson: The Last Olympian', 'Rick Riordan', 2009, 'Fantasy'],
            ['The Giver', 'Lois Lowry', 1993, 'Young Adult'],
            ['Twilight', 'Stephenie Meyer', 2005, 'Young Adult'],
            ['The Maze Runner', 'James Dashner', 2009, 'Young Adult'],
            ['Divergent', 'Veronica Roth', 2011, 'Young Adult'],
            ['The Fault in Our Stars', 'John Green', 2012, 'Young Adult'],
            ['The Hunger Games', 'Suzanne Collins', 2008, 'Young Adult'],
            ['Catching Fire', 'Suzanne Collins', 2009, 'Young Adult'],
            ['Mockingjay', 'Suzanne Collins', 2010, 'Young Adult'],
            ['The Ballad of Songbirds and Snakes', 'Suzanne Collins', 2020, 'Young Adult'],
        ];

        foreach ($books as [$title, $author, $year, $category]) {
            Book::create([
                'title' => $title,
                'author' => $author,
                'year' => $year,
                'category_id' => Category::where('name', $category)->value('id'),
                'cover' => 'images/covers/' . Str::slug($title) . '.svg',
            ]);
        }
    }
}
