<?php
include "koneksi.php";


// Pastikan session id tersedia
$id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <!-- Box Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/detail.css"> <!-- Get navbar & footer style -->
    <link rel="stylesheet" href="../css/utilities.css">
    <link rel="stylesheet" href="../css/homepage.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <title>Details ThomasStore</title>
</head>

<body>
    <?php include("header.php"); ?>

    <!-- Detail Content -->
    <section class="detail pt-lg-60 pb-50">
        <div class="container-xxl container-fluid">
            <div class="detail-header pb-50">
                <h2 class="text-4xl fw-bold color-palette-1 text-start mb-10"><span class="text-white">Top Up</span></h2>
                <p class="text-lg color-palette-1 mb-0"><span class="text-white">Perkuat akun dan jadilah pemenang</p>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-5 pb-30 pb-md-0 pe-md-25 text-md-start">
                    <div class="row align-items-center">
                        <div class="col-md-12 col-4">
                            <img src="../assets/img/mlbb.jpg" width="280" height="380" class="img-fluid" alt="">
                        </div>
                    </div>
                </div>
                <!-- Mobile: Game title -->
                <div class="col-xl-9 col-lg-8 col-md-7 ps-md-25">
                    <!-- Desktop: Game title -->
                    <div class="pb-50 d-md-block d-none">
                        <h2 class="text-4xl fw-bold color-palette-1 text-start mb-10 mt-10"><span
                                class="text-white">Mobile Legends:<br>
                                The New Battle 2024</span></h2>
                        <p class="text-lg color-palette-2 mb-0">Category: Mobile</p>
                    </div>
                    <hr>

                    <form id="transaction-form" action="tambah_transaksi.php" method="POST">
                        <div class="pt-md-50 pt-30">
                            <div class="">
                                <label for="ID" class="form-label text-lg fw-medium color-palette-1 mb-10"><span
                                        class="text-white">Verify ID</span></label>
                                <input type="text" class="form-control rounded-pill text-lg" id="game_id" name="game_id"
                                    aria-describedby="verifyID" placeholder="Enter your ID">
                            </div>
                        </div>
                        <div class="pt-md-50 pb-md-50 pt-30 pb-20">
                            <p class="text-lg fw-medium color-palette-1 mb-md-10 mb-0"><span class="text-white">Nominal
                                    Top Up</span></p>
                            <div class="row justify-content-between">
                                <label class="col-lg-4 col-sm-6 ps-md-15 pe-md-15 pt-md-15 pb-md-15 pt-10 pb-10"
                                    for="topup1">
                                    <input class="d-none" type="radio" id="topup1" name="quantity" value="125">
                                    <div class="detail-card">
                                        <div class="d-flex justify-content-between">
                                            <p class="text-3xl color-palette-1 m-0"><span class="fw-medium">125</span>
                                                Diamond</p>
                                            <svg id="icon-check" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="10" cy="10" r="10" fill="#CDF1FF" />
                                                <path d="M5.83301 10L8.46459 12.5L14.1663 7.5" stroke="#00BAFF"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <p class="text-lg color-palette-1 m-0">Rp 3.250.000</p>
                                    </div>
                                </label>
                                <label class="col-lg-4 col-sm-6 ps-md-15 pe-md-15 pt-md-15 pb-md-15 pt-10 pb-10"
                                    for="topup2">
                                    <input class="d-none" type="radio" id="topup2" name="quantity" value="225">
                                    <div class="detail-card">
                                        <div class="d-flex justify-content-between">
                                            <p class="text-3xl color-palette-1 m-0"><span class="fw-medium">225</span>
                                                Diamond</p>
                                            <svg id="icon-check" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="10" cy="10" r="10" fill="#CDF1FF" />
                                                <path d="M5.83301 10L8.46459 12.5L14.1663 7.5" stroke="#00BAFF"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <p class="text-lg color-palette-1 m-0">Rp 3.250.000</p>
                                    </div>
                                </label>
                                <label class="col-lg-4 col-sm-6 ps-md-15 pe-md-15 pt-md-15 pb-md-15 pt-10 pb-10"
                                    for="topup3">
                                    <input class="d-none" type="radio" id="topup3" name="quantity" value="350">
                                    <div class="detail-card">
                                        <div class="d-flex justify-content-between">
                                            <p class="text-3xl color-palette-1 m-0"><span class="fw-medium">350</span>
                                                Diamond</p>
                                            <svg id="icon-check" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="10" cy="10" r="10" fill="#CDF1FF" />
                                                <path d="M5.83301 10L8.46459 12.5L14.1663 7.5" stroke="#00BAFF"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <p class="text-lg color-palette-1 m-0">Rp 3.250.000</p>
                                    </div>
                                </label>
                                <label class="col-lg-4 col-sm-6 ps-md-15 pe-md-15 pt-md-15 pb-md-15 pt-10 pb-10"
                                    for="topup4">
                                    <input class="d-none" type="radio" id="topup4" name="quantity" value="550">
                                    <div class="detail-card">
                                        <div class="d-flex justify-content-between">
                                            <p class="text-3xl color-palette-1 m-0"><span class="fw-medium">550</span>
                                                Diamond</p>
                                            <svg id="icon-check" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="10" cy="10" r="10" fill="#CDF1FF" />
                                                <path d="M5.83301 10L8.46459 12.5L14.1663 7.5" stroke="#00BAFF"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <p class="text-lg color-palette-1 m-0">Rp 3.250.000</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="pb-md-50 pb-20">
                            <p class="text-lg fw-medium color-palette-1 mb-md-10 mb-0"><span
                                    class="text-white">Payment Method</span></p>
                            <fieldset id="paymentMethod">
                                <div class="row justify-content-between">
                                    <label class="col-lg-4 col-sm-6 ps-md-15 pe-md-15 pt-md-15 pb-md-15 pt-10 pb-10"
                                        for="transfer">
                                        <input class="d-none" type="radio" id="transfer" name="metode"
                                            value="transfer">
                                        <div class="detail-card">
                                            <div class="d-flex justify-content-between">
                                                <p class="text-3xl color-palette-1 m-0"><span
                                                        class="fw-medium">Transfer</span></p>
                                                <svg id="icon-check" width="20" height="20" viewBox="0 0 20 20"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="10" cy="10" r="10" fill="#CDF1FF" />
                                                    <path d="M5.83301 10L8.46459 12.5L14.1663 7.5" stroke="#00BAFF"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <p class="text-lg color-palette-1 m-0">Rp 3.250.000</p>
                                        </div>
                                    </label>
                                    <label class="col-lg-4 col-sm-6 ps-md-15 pe-md-15 pt-md-15 pb-md-15 pt-10 pb-10"
                                        for="gopay">
                                        <input class="d-none" type="radio" id="gopay" name="metode" value="gopay">
                                        <div class="detail-card">
                                            <div class="d-flex justify-content-between">
                                                <p class="text-3xl color-palette-1 m-0"><span
                                                        class="fw-medium">Gopay</span></p>
                                                <svg id="icon-check" width="20" height="20" viewBox="0 0 20 20"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="10" cy="10" r="10" fill="#CDF1FF" />
                                                    <path d="M5.83301 10L8.46459 12.5L14.1663 7.5" stroke="#00BAFF"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <p class="text-lg color-palette-1 m-0">Rp 3.250.000</p>
                                        </div>
                                    </label>
                                    <label class="col-lg-4 col-sm-6 ps-md-15 pe-md-15 pt-md-15 pb-md-15 pt-10 pb-10"
                                        for="ovo">
                                        <input class="d-none" type="radio" id="ovo" name="metode" value="ovo">
                                        <div class="detail-card">
                                            <div class="d-flex justify-content-between">
                                                <p class="text-3xl color-palette-1 m-0"><span
                                                        class="fw-medium">OVO</span></p>
                                                <svg id="icon-check" width="20" height="20" viewBox="0 0 20 20"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="10" cy="10" r="10" fill="#CDF1FF" />
                                                    <path d="M5.83301 10L8.46459 12.5L14.1663 7.5" stroke="#00BAFF"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <p class="text-lg color-palette-1 m-0">Rp 3.250.000</p>
                                        </div>
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                        <div class="d-sm-block d-flex flex-column w-100">
                            <button type="submit"
                                class="btn btn-submit rounded-pill fw-medium text-black border-0 text-lg">Continue</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- End Detail Content -->

    <script>
        $(document).ready(function () {
            $('#transaction-form').submit(function (e) {
                e.preventDefault();

                var game_id = $('#game_id').val();
                var quantity = $('input[name="quantity"]:checked').val();
                var metode = $('input[name="metode"]:checked').val();

                if (game_id && quantity && metode) {
                    this.submit();
                } else {
                    alert('Please fill in all fields');
                }
            });
        });
    </script>

    <?php include("footer.php"); ?>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXlYrd6k3p+2hb6Y4ThD6vM/95W8Q2w1Lht+NEsAmSB5J3mo/rK6c0JKx8v6" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js"
        integrity="sha384-cn7l7gDp0eylZvHXmKrBrsD8e4ITF5Zi5qlIE01kFfRXn/tv6p2K2Kw1T9B6Rmgd" crossorigin="anonymous">
    </script>
</body>

</html>