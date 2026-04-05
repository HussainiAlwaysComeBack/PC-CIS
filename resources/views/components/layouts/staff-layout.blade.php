<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 antialiased font-sans">
    <div class="flex min-h-screen">
        @include('staff.staff-nav')

        <div class="flex-1 ml-64 flex flex-col min-w-0">
            <main class="py-12 px-8">
                <h2 class="text-3xl font-black text-gray-900 mb-8 tracking-tight">
                    {{ $header_title ?? 'Staff Station' }}
                </h2>
                
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>