<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore | Welcome</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; line-height: 1.6; }
        .container { max-width: 800px; margin: auto; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif
        
        <div class="nav">
            <a href="/">Home</a>
            <a href="{{ route('books.index') }}">Books</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>
        
        <h1>Welcome to Our Bookstore</h1>
        <p>Discover amazing books from various genres. Browse our collection and find your next favorite read!</p>
        <a href="{{ route('books.index') }}" class="btn">Browse Books</a>
    </div>
</body>
</html>