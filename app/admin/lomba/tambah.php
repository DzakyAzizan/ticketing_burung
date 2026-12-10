<?php

session_start();

include "../../config/koneksi.php";


if (!isset($_SESSION['admin_id'])) {

    header("Location: ../login.php");
    exit;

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
        Tambah Lomba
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


        .btn-gold:hover {

            background: #f3cf70;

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

                Tambah Lomba

            </h2>


            <a
                href="index.php"
                class="btn btn-secondary"
            >

                Kembali

            </a>

        </div>



        <form
            action="proses_tambah.php"
            method="POST"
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
                    placeholder="Contoh: MASTERPIECE VVVIP ATLANTIS CHAMPIONSHIP"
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
                    placeholder="Contoh: Atlantis Sport Palace, Tangerang Selatan"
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
                    placeholder="Deskripsi singkat mengenai lomba..."
                ></textarea>

            </div>



            <div class="mb-4">

                <label class="form-label">

                    Status

                </label>


                <select
                    name="status"
                    class="form-select"
                >

                    <option value="aktif">

                        Aktif

                    </option>


                    <option value="selesai">

                        Selesai

                    </option>

                </select>

            </div>



            <button
                type="submit"
                class="btn btn-gold px-4"
            >

                SIMPAN LOMBA

            </button>


        </form>


    </div>

</div>


</body>

</html>