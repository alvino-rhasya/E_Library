<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Library</title>
</head>
<body>
    <h1>Welcome to E-Library</h1>

    @auth
        <a href="/dashboard">Dashboard</a>
    @else
        <a href="/login">Login</a>
        <a href="/register">Register</a>
    @endauth
</body>
</html>
