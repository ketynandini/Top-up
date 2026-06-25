<?php
session_start();
include "koneksi.php";

// Pastikan session id tersedia
if (!isset($_SESSION['id'])) {
    $id = null;
} else {
    $id = $_SESSION['id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/utilities.css">
    <title>Header</title>
    <!-- Box Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
</head>
<body>
<!-- Navbar -->
<section>
        <nav class="navbar navbar-expand-lg navbar-light bg-light bg-white pt-lg-20 pb-lg-20 pt-20 pb-20">
            <div class="logo"><i class='bx bx-diamond bx-burst' style='color: #007aec' ><b>ThomasStore</b></i>
            </div>
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto text-lg gap-lg-0 gap-2">
                        <li class="nav-item my-auto">
                            <a class="nav-link" aria-current="page" href="home.php?id=<?php echo $id;?>"><i class='bx bxs-home'></i>Home</a>
                        </li>
                        <li class="nav-item my-auto">
                            <a class="nav-link" href="#featured-game pt-30 pb-30"><i class='bx bxs-joystick'></i>Games</a>
                        </li>
            
                        <li class="nav-item my-auto">
                            <a class="nav-link" href="overview.php?id=<?php echo $id;?>"><i class='bx bxs-cart-alt'></i>Riwayat Transaksi</a>
                        </li>
                        <li class="nav-item my-auto">
                        <?php if(isset($_SESSION['username'])): ?>
                             <li class=".header .username-login">
                             <a class="nav-link" href="editprofile.php?id=<?php echo $id; ?>"><?php echo $_SESSION['fullname']; ?></a>
                                 </li>
                             <?php else: ?>
                                <a class="btn btn-sign-in d-flex justify-content-center ms-lg-2 rounded-pill" href="sign-in_sign-in-up.php" role="button">
                                                Sign In
                                                </a>
                                <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </section>
    
</header>
</body>
</html>
