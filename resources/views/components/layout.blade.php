<html>
    <head>
        <title>{{  $title ?? 'Example Website' }}</title>
        <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
    </head>

    <body>
        <nav>
            <h3>Welcome to my Website</h3>
            <hr>
            {{ $slot }}
        </nav>
        <footer>
            <hr/>
            Aguilar BSIT3A - ADS Laravel Activity
        </footer>
    </body>
</html>