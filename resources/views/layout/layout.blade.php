<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Default Title')</title>
</head>
<body>
    <header>
        <h1>Layout dengan Blade Template Laravel</h1>
    </header>
    
    <div id="sidebar">
        @yield('sidebar') </div>
    
    <main>
        <article>
            @yield('content') 
        </article>
    </main>
</body>
</html>