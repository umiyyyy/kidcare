<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alfarouq Travel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            background: url('{{ asset('images/bg-login.jpg') }}') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.85);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }

        .login-card img {
            width: 140px;
            margin-bottom: 20px;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-login {
            width: 100%;
            background-color: #1b5e4b;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #144838;
        }

        .text-small {
            font-size: 14px;
            margin-top: 15px;
        }

        a {
            color: #0056b3;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background-color: white;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 6px;
            margin-top: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .google-btn:hover {
            background-color: #f5f5f5;
        }

        .google-btn img {
            width: 18px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Alfarouq Travel">

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <p class="text-small">
            Belum punya akun? 
            <a href="{{ route('register') }}">Daftar</a>
        </p>

        <p style="margin: 10px 0; font-size: 14px;">Atau masuk dengan</p>

        <div class="google-btn">
            <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google">
            Masuk dengan Google
        </div>
    </div>

</body>
</html>
