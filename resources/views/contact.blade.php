<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore | Contact Us</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; line-height: 1.6; }
        .container { max-width: 800px; margin: auto; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; }
        .contact-info { background: #e9ecef; padding: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/">Home</a>
            <a href="{{ route('books.index') }}">Books</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>
        
        <h1>Contact Us</h1>
        <div class="contact-info">
            <p><strong>Email:</strong> info@bookstore.com</p>
            <p><strong>Phone:</strong> (555) 123-4567</p>
            <p><strong>Address:</strong> 123 Book Street, Reading City, RC 12345</p>
            <p><strong>Hours:</strong> Monday-Friday, 9am-5pm</p>
        </div>
        <p><a href="/">Return to Homepage</a></p>
    </div>
</body>
</html>