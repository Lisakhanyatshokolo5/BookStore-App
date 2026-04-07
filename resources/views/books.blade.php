<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore | Books List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; line-height: 1.6; }
        .container { max-width: 800px; margin: auto; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; }
        .book-list { list-style: none; padding: 0; }
        .book-item { border: 1px solid #ddd; margin-bottom: 15px; padding: 15px; border-radius: 5px; }
        .book-title { font-size: 1.2em; font-weight: bold; color: #333; }
        .book-author { color: #666; margin-top: 5px; }
        .btn-details { display: inline-block; margin-top: 10px; padding: 5px 10px; background: #28a745; color: white; text-decoration: none; border-radius: 3px; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/">Home</a>
            <a href="{{ route('books.index') }}">Books</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>
        
        <h1>Our Book Collection</h1>
        
        @if(empty($books))
            <p>No books available at the moment.</p>
        @else
            <div class="book-list">
                @foreach($books as $book)
                    <div class="book-item">
                        <div class="book-title">{{ $book['title'] }}</div>
                        <div class="book-author">By: {{ $book['author'] }} ({{ $book['year'] }})</div>
                        <div class="book-price">${{ number_format($book['price'], 2) }}</div>
                        <a href="{{ route('books.show', ['id' => $book['id'], 'category' => $book['category']]) }}" class="btn-details">View Details</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>