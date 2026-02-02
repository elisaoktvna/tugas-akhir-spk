<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assetlogin/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        .login-content .register-link {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }

        .login-content .register-link a {
            color: #38d39f;
            font-weight: 500;
            text-decoration: none;
        }

        .btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <img class="wave" src="{{ asset('assetlogin/img/wave.png') }}">
    <div class="container">
        <div class="img">
            <img src="{{ asset('assetlogin/img/bg.svg') }}">
        </div>
        <div class="login-content">
            <form action="index.html" method="POST">
                <img src="{{ asset('assetlogin/img/avatar.svg') }}">
                <h2 class="title">Login</h2>

                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <h5>Username</h5>
                        <input type="text" class="input" name="username" required>
                    </div>
                </div>

                <div class="input-div pass">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Password</h5>
                        <input type="password" class="input" name="password"  required>
                    </div>
                </div>

                <a href="#">Forgot Password?</a>
                <input type="submit" class="btn" value="Login">

                <div class="register-link">
                    <span>
                        Belum punya akun?
                        <a href="{{ url('/register') }}">Daftar</a>
                    </span>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="{{ asset('assetlogin/js/main.js') }}"></script>
</body>
</html>
