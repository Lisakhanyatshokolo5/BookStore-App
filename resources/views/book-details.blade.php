<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore | {{ $book['title'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; line-height: 1.6; }
        .container { max-width: 800px; margin: auto; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; }
        .book-details { border: 1px solid #ddd; padding: 20px; border-radius: 5px; background: #f9f9f9; }
        .book-title { font-size: 1.5em; font-weight: bold; color: #333; margin-bottom: 10px; }
        .book-meta { color: #666; margin-bottom: 15px; }
        .book-description { margin: 20px 0; line-height: 1.8; }
        .btn-back { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        .category-badge { display: inline-block; padding: 3px 8px; background: #6c757d; color: white; border-radius: 3px; font-size: 0.8em; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/">Home</a>
            <a href="{{ route('books.index') }}">Books</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>
        
        <div class="book-details">
            <div class="book-title">
                {{ $book['title'] }}
                @if($category)
                    <span class="category-badge">{{ $category }}</span>
                @endif
            </div>
            <div class="book-meta">
                <strong>Author:</strong> {{ $book['author'] }}<br>
                <strong>Year:</strong> {{ $book['year'] }}<br>
                <strong>Price:</strong> ${{ number_format($book['price'], 2) }}<br>
                <strong>Category:</strong> {{ ucfirst($book['category']) }}
            </div>
            <div class="book-description">
                <strong>Description:</strong><br>
                {{ $book['description'] }}
            </div>
            <a href="{{ route('books.index') }}" class="btn-back">Back to Books</a>
        </div>
    </div>
</body>
</html>