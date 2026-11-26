@props(['title' => 'Laracasts'])

<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }}</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="navbar bg-base-100 shadow-sm">

        <div class="navbar-start">
            <a href="/ideas" class="btn btn-ghost text-xl">Idea</a>
        </div>

        <div class="navbar-center">
            <ul class="menu menu-horizontal px-1">
                <li><a href="/ideas">Home</a></li>

                @auth
                    <li><a href="/ideas/create">New Idea</a></li>
                @endauth
            </ul>
        </div>

        <div class="navbar-end gap-2">

            @guest
                <a href="/login" class="btn btn-ghost">Log In</a>
                <a href="/register" class="btn">Register</a>
            @endguest

            @auth
                <span>{{ auth()->user()->name }}</span>

                <form action="/logout" method="POST">
                    @csrf

                    <button class="btn">Log Out</button>
                </form>
            @endauth

        </div>

    </div>

    <main class="p-6 max-w-xl mx-auto">
        {{ $slot }}
    </main>

</body>
</html>