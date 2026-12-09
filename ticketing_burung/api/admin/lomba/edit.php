<?php

session_start();

include "../../config/koneksi.php";


if (!isset($_SESSION['admin_id'])) {

    header("Location: ../login.php");
    exit;

}


$id = intval(
    $_GET['id']
    ?? 0
);


if ($id <= 0) {

    header("Location: index.php");
    exit;

}


$query = mysqli_query($conn, "

    SELECT *

    FROM lomba

    WHERE id = '$id'

    LIMIT 1

");


$data = mysqli_fetch_assoc(
    $query
);


if (!$data) {

    die(
        "Data lomba tidak ditemukan."
    );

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
        Edit Lomba
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <style>

        body {

            background: #080808;

            color: #fff;

            font-family: Arial, sans-serif;

        }


        .container-form {

            max-width: 900px;

            margin: 40px auto;

            padding: 20px;

        }


        .card-form {

            background: #111;

            border:
                1px solid #292929;

            border-radius: 15px;

            padding: 30px;

        }


        .title {

            color: #e5b957;

            font-weight: bold;

        }


        .section-title {

            color: #e5b957;

            border-bottom:
                1px solid #292929;

            padding-bottom: 10px;

            margin-top: 20px;

            margin-bottom: 20px;

        }


        .form-label {

            color: #ccc;

        }


        .form-control,
        .form-select {

            background: #1b1b1b;

            color: #fff;

            border:
                1px solid #333;

        }


        .form-control:focus,
        .form-select:focus {

            background: #1b1b1b;

            color: #fff;

            border-color:
                #e5b957;

            box-shadow: none;

        }


        .form-select option {

            background: #111;

            color: #fff;

        }


        textarea.form-control {

            min-height: 140px;

        }


        .btn-gold {

            background: #e5b957;

            color: #111;

            border: none;

            font-weight: bold;

        }

    </style>

</head>


<body>


<div class="container-form">

    <div class="card-form">


        <div
            class="d-flex justify-content-between align-items-center mb-4"
        >

            <h2 class="title mb-0">

                Edit Lomba

            </h2>


            <a
                href="index.php"
                class="btn btn-secondary"
            >

                Kembali

            </a>

        </div>



        <form
            action="proses_edit.php"
            method="POST"
        >


            <input
                type="hidden"
                name="id"
                value="<?= $data['id']; ?>"
            >


            <h5 class="section-title">

                Informasi Event

            </h5>


            <div class="mb-3">

                <label class="form-label">

                    Nama Lomba

                </label>


                <input
                    type="text"
                    name="nama_lomba"
                    class="form-control"
                    value="<?= htmlspecialchars(
                        $data['nama_lomba']
                    ); ?>"
                    required
                >

            </div>



            <div class="row">


                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Tanggal Lomba

                    </label>


                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= $data['tanggal']; ?>"
                        required
                    >

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Jam Mulai

                    </label>


                    <input
                        type="time"
                        name="jam_mulai"
                        class="form-control"
                        value="<?= $data['jam_mulai']; ?>"
                        required
                    >

                </div>


            </div>



            <div class="mb-3">

                <label class="form-label">

                    Lokasi

                </label>


                <input
                    type="text"
                    name="lokasi"
                    class="form-control"
                    value="<?= htmlspecialchars(
                        $data['lokasi']
                    ); ?>"
                    required
                >

            </div>



            <div class="mb-3">

                <label class="form-label">

                    Deskripsi

                </label>


                <textarea
                    name="deskripsi"
                    class="form-control"
                ><?= htmlspecialchars(
                    $data['deskripsi']
                ); ?></textarea>

            </div>



            <div class="mb-4">

                <label class="form-label">

                    Status

                </label>


                <select
                    name="status"
                    class="form-select"
                >

                    <option
                        value="aktif"
                        <?= $data['status'] == 'aktif'
                            ? 'selected'
                            : ''; ?>
                    >

                        Aktif

                    </option>


                    <option
                        value="selesai"
                        <?= $data['status'] == 'selesai'
                            ? 'selected'
                            : ''; ?>
                    >

                        Selesai

                    </option>

                </select>

            </div>



            <button
                type="submit"
                class="btn btn-gold px-4"
            >

                SIMPAN PERUBAHAN

            </button>


        </form>


    </div>

</div>


</body>

</html>