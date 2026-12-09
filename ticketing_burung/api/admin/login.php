<?php

session_start();

include "../config/koneksi.php";


/*
|--------------------------------------------------------------------------
| Kalau sudah login
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['admin_id'])) {

    header("Location: index.php");

    exit;

}


$error = "";


/*
|--------------------------------------------------------------------------
| Proses Login
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim(
        $_POST['username'] ?? ''
    );

    $password = trim(
        $_POST['password'] ?? ''
    );


    if ($username == '' || $password == '') {

        $error =
            "Username dan password wajib diisi.";

    } else {

        $username = mysqli_real_escape_string(
            $conn,
            $username
        );


        /*
        |--------------------------------------------------------------------------
        | Password menggunakan MD5
        | Sama dengan password admin di database
        |--------------------------------------------------------------------------
        */

        $password = md5($password);


        $query = mysqli_query(
            $conn,
            "SELECT *
             FROM users
             WHERE username = '$username'
             AND password = '$password'
             AND role = 'admin'
             LIMIT 1"
        );


        if (mysqli_num_rows($query) > 0) {

            $admin = mysqli_fetch_assoc(
                $query
            );


            $_SESSION['admin_id'] =
                $admin['id'];

            $_SESSION['admin_nama'] =
                $admin['nama'];

            $_SESSION['admin_username'] =
                $admin['username'];


            header(
                "Location: index.php"
            );

            exit;

        } else {

            $error =
                "Username atau password salah.";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Login Admin
    </title>

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >

    <style>

        body {

            margin: 0;

            background:
                radial-gradient(
                    circle at top,
                    #35250d,
                    #080808 55%
                );

        }


        .login-page {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

        }


        .login-box {

            width: 100%;

            max-width: 420px;

            background: #111;

            border: 1px solid #8d6828;

            border-radius: 15px;

            padding: 35px;

            box-shadow:
                0 25px 60px rgba(0,0,0,.7);

        }


        .login-logo {

            text-align: center;

            margin-bottom: 30px;

        }


        .login-logo h1 {

            margin: 0;

            font-family: Georgia, serif;

            color: #e7bd5d;

            font-size: 32px;

        }


        .login-logo p {

            color: #777;

            font-size: 12px;

            letter-spacing: 3px;

            margin-top: 8px;

        }


        .form-group {

            margin-bottom: 18px;

        }


        .form-group label {

            display: block;

            color: #ccc;

            margin-bottom: 7px;

            font-size: 14px;

        }


        .form-control {

            width: 100%;

            padding: 13px;

            box-sizing: border-box;

            border-radius: 7px;

            border: 1px solid #3a3a3a;

            background: #080808;

            color: white;

            outline: none;

        }


        .form-control:focus {

            border-color: #bd8b32;

        }


        .login-button {

            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 7px;

            cursor: pointer;

            font-weight: bold;

            color: #111;

            background:
                linear-gradient(
                    135deg,
                    #936118,
                    #f1cc70,
                    #936118
                );

        }


        .error-box {

            background: #321515;

            border: 1px solid #743535;

            color: #ffaaaa;

            padding: 12px;

            border-radius: 7px;

            margin-bottom: 18px;

            font-size: 13px;

        }


        .back-home {

            display: block;

            text-align: center;

            margin-top: 20px;

            color: #888;

            text-decoration: none;

            font-size: 13px;

        }


        .back-home:hover {

            color: #e7bd5d;

        }

    </style>

</head>


<body>


<div class="login-page">


    <div class="login-box">


        <div class="login-logo">

            <h1>
                MASTERPIECE
            </h1>

            <p>
                ADMIN PANEL
            </p>

        </div>


        <?php if ($error != ''): ?>

            <div class="error-box">

                <?= htmlspecialchars(
                    $error
                ); ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action=""
        >


            <div class="form-group">

                <label>
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

            </div>


            <button
                type="submit"
                class="login-button"
            >

                LOGIN ADMIN

            </button>


        </form>


        <a
            href="../index.php"
            class="back-home"
        >

            ← Kembali ke Website

        </a>


    </div>

</div>


</body>

</html>