<?php
session_start();

//mengecek apakah sudah login atau belum
if (isset($_SESSION["username"]) || isset($_SESSION["name"])){
    header("Location: dashboard.php");
}


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Mercure Tangerang Centre Hotel</title>

    <link rel="icon" type="../image/png" href="../assets/images/favicon.png">
    <link href="../dist/css/style.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #101d35, #1c3150, #263f5e);
        }

        .main-wrapper {
            min-height: 100vh;
        }

        .auth-wrapper {
            min-height: 100vh;
            padding: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-box {
            width: 100%;
            max-width: 430px;
            padding: 40px;
            background: #ffffff;
            border-radius: 16px;
            border: none !important;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
        }

        .hotel-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .hotel-logo img {
            max-width: 160px;
            max-height: 75px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .hotel-name {
            font-size: 25px;
            font-weight: 700;
            color: #172b49;
            letter-spacing: 1px;
        }

        .hotel-subtitle {
            font-size: 13px;
            color: #8993a4;
            margin-top: 5px;
        }

        .login-title {
            font-size: 21px;
            font-weight: 600;
            color: #243752;
            margin-bottom: 7px;
        }

        .login-description {
            color: #929baa;
            font-size: 13px;
            margin-bottom: 27px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #34445d;
            margin-bottom: 8px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group-text {
            background: #f5f7fa;
            border: 1px solid #e3e8ef;
            color: #b18a43;
            padding: 12px 15px;
        }

        .form-control {
            height: 48px;
            border: 1px solid #e3e8ef;
            background: #f5f7fa;
            font-size: 14px;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: #b18a43;
            box-shadow: 0 0 0 3px rgba(177, 138, 67, 0.12);
        }

        .btn-login {
            width: 100%;
            height: 48px;
            background: #b18a43;
            border: none;
            border-radius: 7px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #967136;
            color: white;
            transform: translateY(-2px);
        }

        .login-footer {
            text-align: center;
            border-top: 1px solid #edf0f4;
            margin-top: 25px;
            padding-top: 18px;
            font-size: 11px;
            color: #a0a8b5;
        }

        @media (max-width: 480px) {
            .auth-box {
                padding: 30px 23px;
            }

            .hotel-name {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="main-wrapper">

        <div class="auth-wrapper">

            <div class="auth-box">

                <!-- LOGIN FORM -->
                <div id="loginform">

                    <div class="hotel-logo">

                        <!-- <img src="assets/images/logo.png" alt="GranLuxe Hotel"> -->

                        <div class="hotel-name">Mercure Tangerang Centre HOTEL</div>

                        <div class="hotel-subtitle">
                            Hotel Management System
                        </div>

                    </div>

                    <div class="login-title">Welcome Back!</div>

                    <div class="login-description">
                        Silakan masuk untuk mengakses sistem hotel.
                    </div>

                    <form class="form-horizontal" action="../process/process_login.php" method="POST">

                        <div class="form-group">

                            <label class="form-label">Username</label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="ti-user"></i>
                                </span>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    placeholder="Masukkan username"
                                    required
                                >

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="form-label">Password</label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="ti-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    required
                                >

                            </div>

                        </div>

                        <button type="submit" class="btn btn-login">
                            Login <i class="ti-arrow-right ms-1"></i>
                        </button>

                    </form>

                    <div class="login-footer">
                        &copy; 2026 Mercure Tangerang Centre Hotel. All Rights Reserved.
                    </div>

                </div>
            </div>

        </div>

    </div>

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- <script>

        $(".preloader").fadeOut();

        // Login and Recover Password

        $('#to-recover').on("click", function (e) {

            e.preventDefault();

            $("#loginform").slideUp();
            $("#recoverform").fadeIn();

        });

        $('#to-login').on("click", function (e) {

            e.preventDefault();

            $("#recoverform").hide();
            $("#loginform").fadeIn();

        });

    </script> -->

</body>
</html>
