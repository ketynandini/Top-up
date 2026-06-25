<?php
session_start();
include "koneksi.php";

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query_sql = "SELECT * FROM transactions";
$hasil = mysqli_query($conn, $query_sql);

// Check if the query was successful
// if (!$hasil) {
//     die("Query failed: " . mysqli_error($conn));
// }

// $data = [];
// while ($row = mysqli_fetch_assoc($hasil)) {
//     $data[] = $row;
// }
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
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
    <link rel="stylesheet" href="../css/utilities.css">
    <link rel="stylesheet" href="../css/checkout.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" 
        rel="stylesheet">

    <title>Checkout StoreGG</title>
</head>

<body>
    <!-- Checkout Content -->
    <section class="checkout mx-auto pt-md-100 pb-md-145 pt-30 pb-30">
        
            <div class="container-fluid" action="tampil_checkout.php">
                <div class="logo text-md-center text-start pb-50">
                    <div class="logo-checkout">
                        <i class='bx bx-diamond bx-flashing' style='color:#007aec'></i>
                    </div>
                </div>
                <div class="title-text pt-md-50 pt-0">
                    <h2 class="text-4xl fw-bold color-palette-1 mb-10">Checkout</h2>
                    <p class="text-lg color-palette-1 mb-0">Waktunya meningkatkan cara bermain</p>
                </div>
                <div class="game-checkout d-flex flex-row align-items-center pt-md-70 pb-md-70 pt-40 pb-40">
                    <div class="pe-4">
                        <div class="cropped">
                            <img src="../assets/img/mlbb.jpg" class="img-fluid" alt="">
                        </div>
                    </div>
                    <div>
                        <p class="fw-bold text-xl color-palette-1 mb-10">Mobile Legends:<br> The New Battle 2021</p>
                        <p class="color-palette-2 m-0">Category: Mobile</p>
                    </div>
                </div>
                <hr>
                <div class="purchase pt-md-50 pt-30">
                    <h2 class="fw-bold text-xl color-palette-1 mb-20">Purchase Details</h2>
                    <p class="text-lg color-palette-1 mb-20">Your Game ID <span class="purchase-details"><?= $data['game_id']; ?></span></p>
                    <!-- <p class="text-lg color-palette-1 mb-20">Order ID <span class="purchase-details"><?= $data['order_id']; ?></span></p> -->
                    <p class="text-lg color-palette-1 mb-20">Item <span class="purchase-details"><?= $data['quantity']; ?></span></p>
                    <p class="text-lg color-palette-1 mb-20">Price <span class="purchase-details"><?= $data['price']; ?></span></p>
                    <!-- <p class="text-lg color-palette-1 mb-20">Total <span class="purchase-details color-palette-4">Rp <?= number_format($data['total'], 2, ',', '.'); ?></span></p> -->
                </div>
                <div class="payment pt-md-50 pb-md-50 pt-10 pb-10">
                    <h2 class="fw-bold text-xl color-palette-1 mb-20">Payment Informations</h2>
                    <!-- <p class="text-lg color-palette-1 mb-20">Your Account Name <span class="purchase-details"><?= $data['account_name']; ?></span></p> -->
                    <p class="text-lg color-palette-1 mb-20">Type <span class="payment-details"><?= $lidatast['metode']; ?></span></p>
                    <p class="text-lg color-palette-1 mb-20">Bank Number <span class="payment-details">1800 - 9090 - 2021</span></p>
                </div>
                <label class="checkbox-label text-lg color-palette-1">I have transferred the money
                    <input type="checkbox">
                    <span class="checkmark"></span>
                </label>
                <div class="d-md-block d-flex flex-column w-100 pt-50">
                    <a class="btn btn-confirm-payment rounded-pill fw-medium text-white border-0 text-lg" 
                        href="complete-checkout.php" role="button">Confirm Payment</a>
                </div>
            </div>
       
    </section>

    <script>
        $(document).ready(function(){
            $('.clickable-div').click(function(){
                window.location.href = 'tampil_checkout.php';
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>

</body>

</html>