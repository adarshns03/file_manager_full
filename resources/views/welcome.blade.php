<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>purefile</title>
</head>

<body>

    <div class="top-bar">
        <h2 class="project-name">purefile.</h2>

        @if (Route::has('login'))
            <div class="auth-links">
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </div>
        @endif
    </div>

    <div class="center">
        <div class="tagline">
            <h1>Files</h1>
            <h1>simplified.</h1>
        </div>
    </div>

    <!-- Styles -->
    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: Arial, sans-serif;
            background: #fdfeff;
            color: white;
        }

        .top-bar {
            position: absolute;
            top: 20px;
            left: 30px;
            right: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .project-name {
            font-size: 20px;
            font-weight: bold;
            color: #6875f5;
        }

        .auth-links a {
            margin-left: 15px;
            font-size: 14px;
            color: #6875f5;
            text-decoration: none;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        .center {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .tagline {
            font-size: 32px;
            font-weight: 300;
            text-align: left;
            color: #6875f5;
        }
    </style>

</body>
</html>
