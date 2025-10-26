<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset("assets/style.css") }}" rel="stylesheet">
</head>
<body>

<body class="bg-gray-100 font-sans leading-normal text-gray-800 flex">
    <div class="flex flex-col md:flex-row min-h-screen">
        @include('partials.sidebar')
        
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>