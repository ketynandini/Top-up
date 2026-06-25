<?php
require 'koneksi.php';

//  variabel POST telah di-set sebelum digunakan
if(isset($_POST["game_id"], $_POST["quantity"], $_POST["metode"])) {
    // Escape input untuk mencegah SQL Injection
    $game_id = mysqli_real_escape_string($conn, $_POST["game_id"]);
    $quantity = mysqli_real_escape_string($conn, $_POST["quantity"]);
    $metode =  mysqli_real_escape_string($conn, $_POST["metode"]);

    // Query SQL dengan menggunakan parameterized query untuk keamanan
    $sql = "INSERT INTO transactions (game_id, quantity, metode) VALUES (?, ?, ?)";
    
    // Persiapkan statement
    $stmt = mysqli_prepare($conn, $sql);
    
    // Bind parameter ke statement
    mysqli_stmt_bind_param($stmt, "iss", $game_id, $quantity, $metode);
    
    // Eksekusi statement
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        
        // Redirect ke halaman checkout setelah insert berhasil
        header("Location: checkout.php");
        exit();
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }
} else {
    echo "Error: Missing POST data";
}

// Tutup koneksi
mysqli_close($conn);
?>