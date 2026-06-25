<?php
include "koneksi.php";

// $user = mysqli_real_escape_string($conn, $_POST["username"]);
$game_id = mysqli_real_escape_string($conn, $_POST["game_id"]);
$quantity = mysqli_real_escape_string($conn, $_POST["quantity"]);
$metode = mysqli_real_escape_string($conn, $_POST["metode"]);


$query_sql = "SELECT * FROM transactions";

$hasil = mysqli_query($conn, $query_sql);


if ($hasil) {
    header("Location:complete-checkout.php");
} else {
    echo "Error" . mysqli_error($conn);
}
?>