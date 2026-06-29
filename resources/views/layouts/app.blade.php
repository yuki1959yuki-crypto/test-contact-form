<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FashionablyLate</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4efe9; min-height: 100vh;">

    <header style="background-color: #ffffff; border-bottom: 1px solid #e0dad4; position: relative;">
        <div
            style="max-width: 1200px; margin: 0 auto; padding: 25px 40px; display: flex; justify-content: flex-end; align-items: center; box-sizing: border-box; min-height: 90px; font-family: 'Times New Roman', serif;">

            <h1
                style="color: #8b7f73; font-size: 28px; font-weight: normal; margin: 0; letter-spacing: 1px; position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);">
                FashionablyLate
            </h1>

            <div style="position: relative; z-index: 10;">
                @if (request()->routeIs('login'))
                    <a href="{{ route('register') }}"
                        style="border: 1px solid #bfb2a7; color: #bfb2a7; text-decoration: none; padding: 8px 24px; font-size: 13px; font-family: sans-serif; transition: background 0.2s;">
                        register
                    </a>
                @elseif (request()->routeIs('register'))
                    <a href="{{ route('login') }}"
                        style="border: 1px solid #bfb2a7; color: #bfb2a7; text-decoration: none; padding: 8px 24px; font-size: 13px; font-family: sans-serif; transition: background 0.2s;">
                        login
                    </a>
                @else
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
                        @csrf
                        <button type="submit"
                            style="background: none; border: 1px solid #bfb2a7; color: #bfb2a7; padding: 6px 24px; font-size: 13px; font-family: sans-serif; cursor: pointer; transition: background 0.2s;">
                            logout
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

</body>

</html>