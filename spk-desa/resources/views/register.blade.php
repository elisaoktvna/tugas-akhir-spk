<!DOCTYPE html>
<html lang="id">
<head>
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * { padding: 0; margin: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; overflow: hidden; background-color: #fff; }
        .wave { position: fixed; bottom: 0; left: 0; height: 100%; z-index: -1; }

        .container {
            width: 100vw;
            height: 100vh;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            padding: 0 2rem;
        }

        .img { display: flex; justify-content: flex-end; align-items: center; }
        .img img { width: 500px; }

        .login-content {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            text-align: center;
            padding-left: 5rem;
        }

        /* --- PERBAIKAN CARD REGISTER --- */
        .login-card {
            background: #ffffff;
            width: 380px; /* Lebar sama dengan login */
            padding: 30px 35px; /* Padding lebih ramping */
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            z-index: 10;
        }

        .login-card img { height: 70px; margin-bottom: 5px; }
        .login-card h2 { margin-bottom: 10px; color: #333; text-transform: uppercase; font-size: 1.8rem; }

        /* Jarak input diperketat agar tidak berantakan */
        .input-div {
            position: relative;
            display: grid;
            grid-template-columns: 7% 93%;
            margin: 10px 0; /* Jarak antar input diperkecil (dari 15px ke 10px) */
            padding: 5px 0;
            border-bottom: 2px solid #d9d9d9;
        }

        /* Anti Kotak Biru Autofill */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            -webkit-text-fill-color: #555 !important;
        }

        .input-div:before, .input-div:after {
            content: '';
            position: absolute;
            bottom: -2px;
            width: 0%;
            height: 2px;
            background-color: #38d39f;
            transition: .4s;
        }
        .input-div:after { right: 50%; }
        .input-div:before { left: 50%; }
        .input-div.focus:after, .input-div.focus:before { width: 50%; }
        .input-div.focus > .i > i { color: #38d39f; }
        .input-div.focus > .div > h5 { top: -5px; font-size: 13px; color: #38d39f; }

        .input-div > .i { color: #d9d9d9; display: flex; justify-content: center; align-items: center; }
        .input-div > .div { position: relative; height: 35px; } /* Tinggi input dikurangi sedikit */

        .input-div > .div > h5 {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 16px;
            transition: .3s;
        }

        .input {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            background: none;
            padding: 0.3rem 0.5rem;
            font-size: 1.1rem;
            color: #555;
            font-family: 'poppins', sans-serif;
        }

        .btn {
            display: block;
            width: 100%;
            height: 45px;
            border-radius: 25px;
            outline: none;
            border: none;
            background-image: linear-gradient(to right, #32be8f, #38d39f);
            background-size: 200%;
            font-size: 1rem;
            color: #fff;
            text-transform: uppercase;
            margin: 1rem 0 0.5rem 0;
            cursor: pointer;
            transition: .5s;
        }
        .btn:hover { background-position: right; }

        .login-link { font-size: 0.8rem; color: #777; margin-top: 10px; }
        .login-link a { color: #38d39f; text-decoration: none; font-weight: bold; }

        @media screen and (max-width: 1050px) {
            .img { display: none; }
            .container { grid-template-columns: 1fr; }
            .login-content { justify-content: center; padding-left: 0; }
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
            <div class="login-card">
                <form action="{{ route('register') }}" method="POST" autocomplete="off">
                    @csrf
                    <img src="{{ asset('assetlogin/img/avatar.svg') }}">
                    <h2 class="title">Register</h2>

                    <div class="input-div one">
                        <div class="i"><i class="fas fa-user-circle"></i></div>
                        <div class="div">
                            <h5>Nama Lengkap</h5>
                            <input type="text" class="input" name="nama_lengkap" required>
                        </div>
                    </div>

                    <div class="input-div one">
                        <div class="i"><i class="fas fa-user"></i></div>
                        <div class="div">
                            <h5>Username</h5>
                            <input type="text" class="input" name="username" required>
                        </div>
                    </div>

                    <div class="input-div pass">
                        <div class="i"><i class="fas fa-lock"></i></div>
                        <div class="div">
                            <h5>Password</h5>
                            <input type="password" class="input" name="password" required>
                        </div>
                    </div>

                    <div class="input-div one">
                        <div class="i"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="div">
                            <h5>Alamat</h5>
                            <input type="text" class="input" name="alamat" required>
                        </div>
                    </div>

                    <input type="submit" class="btn" value="Register">

                    <div class="login-link">
                        Sudah punya akun? <a href="{{ url('/login') }}">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="{{ asset('assetlogin/js/main.js') }}"></script>
</body>
</html>
