<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assetlogin/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        .login-content .login-link {
            margin-top: 10px;
            text-align: center;
            font-size: 14px;
        }

        .login-content .login-link a {
            color: #38d39f;
            font-weight: 500;
            text-decoration: none;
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
            <form action="/prosesRegister" method="POST">
                @csrf
                <img src="{{ asset('assetlogin/img/avatar.svg') }}">
                <h2 class="title">Register</h2>

                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="div">
                        <h5>Nama Lengkap</h5>
                        <input type="text" class="input" name="nama_lengkap" required>
                    </div>
                </div>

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
                        <input type="password" class="input" name="password" required>
                    </div>
                </div>

                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="div">
                        <h5>Alamat</h5>
                        <input type="text" class="input" name="alamat" required>
                    </div>
                </div>

                <input type="submit" class="btn" value="Register">

                {{-- Tambahan: link ke login --}}
                <div class="login-link">
                    <span>
                        Sudah punya akun?
                        <a href="{{ url('/login') }}">
                            Login
                        </a>
                    </span>
                </div>

            </form>
        </div>
    </div>
    <script type="text/javascript" src="{{ asset('assetlogin/js/main.js') }}"></script>
</body>
</html>
