<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Age Verification</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .container { max-width: 500px; margin: auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Age Verification Required</h1>
        <p>Please enter your age to access the restricted page.</p>
        
        <form action="/restricted" method="GET">
            <div class="form-group">
                <label for="age">Your Age:</label>
                <input type="number" name="age" id="age" required min="1" max="120">
            </div>
            <button type="submit">Access Restricted Page</button>
        </form>
        
        <p style="margin-top: 20px;"><a href="/">Back to Home</a></p>
    </div>
</body>
</html>