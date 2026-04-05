<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <nav>
        <h1>PC(CIS)</h1>
        <a href="/home">Home</a>
    </nav>

    <main class="container mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>