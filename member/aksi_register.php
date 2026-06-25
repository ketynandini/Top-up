<?php
require 'koneksi.php';

if (isset($_POST["fullname"], $_POST["username"], $_POST["email"], $_POST["no_handphone"], $_POST["password"])) {
    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $no_handphone = mysqli_real_escape_string($conn, $_POST["no_handphone"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    // Cek apakah username atau email sudah ada
    $check_sql = "SELECT * FROM db_user WHERE username='$username' OR email='$email'";
    $result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($result) > 0) {
        echo "Pendaftaran Gagal: Username atau Email sudah digunakan.";
        echo "<script>
            setTimeout(function() {
                window.location.href = 'sign-in_sign-in-up.php';
            }, 2000);
        </script>";
    } else {
        // Insert data ke database
        $query_sql = "INSERT INTO db_user (fullname, username, email, no_handphone, password) 
                    VALUES ('$fullname', '$username', '$email', '$no_handphone', '$password')";

        if (mysqli_query($conn, $query_sql)) {
            header("Location:sign-in_sign-in-up.php");
            exit();
        } else {
            echo "Pendaftaran Gagal: " . mysqli_error($conn);
        }
    }
} else {
    echo "Error: Missing POST data";
}

mysqli_close($conn);
?>
