<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    private function getBooks()
    {
        return [
            1 => [
                'id' => 1,
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'year' => 1925,
                'price' => 12.99,
                'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for the beautiful Daisy Buchanan.',
                'category' => 'fiction'
            ],
            2 => [
                'id' => 2,
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'year' => 1960,
                'price' => 14.99,
                'description' => 'The story of racial injustice and the loss of innocence in the American South.',
                'category' => 'fiction'
            ],
            3 => [
                'id' => 3,
                'title' => '1984',
                'author' => 'George Orwell',
                'year' => 1949,
                'price' => 11.99,
                'description' => 'A dystopian social science fiction novel about totalitarianism.',
                'category' => 'science-fiction'
            ],
            4 => [
                'id' => 4,
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'year' => 1937,
                'price' => 15.99,
                'description' => 'A fantasy novel about the adventures of Bilbo Baggins.',
                'category' => 'fantasy'
            ],
        ];
    }
    
    public function index()
    {
        $books = $this->getBooks();
        return view('books', compact('books'));
    }
    
    public function show($id, $category = null)
    {
        $books = $this->getBooks();
        
        if (!isset($books[$id])) {
            abort(404, 'Book not found');
        }
        
        $book = $books[$id];
        
        if ($category && $book['category'] !== $category) {
            abort(404, 'Book not found in this category');
        }
        
        return view('book-details', compact('book', 'category'));
    }
}