<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pastikan data yang diterima sesuai dengan yang diharapkan
    if(isset($_POST["id"], $_POST["fullname"], $_POST["email"], $_POST["no_handphone"], $_POST["password"])) {
        $id = mysqli_real_escape_string($conn, $_POST["id"]);
        $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
        $email = mysqli_real_escape_string($conn, $_POST["email"]);
        $no_handphone = mysqli_real_escape_string($conn, $_POST["no_handphone"]);
        $password = mysqli_real_escape_string($conn, $_POST["password"]);

        // Lakukan update ke database
        $query_sql = "UPDATE db_user
                    SET fullname = '$fullname', 
                    email = '$email', 
                    no_handphone = '$no_handphone',
                    password = '$password'
                    WHERE id = '$id'";

        $hasil = mysqli_query($conn, $query_sql);

        if ($hasil) {
            // Jika berhasil, arahkan kembali ke halaman home dengan menyertakan parameter id
            header("Location: home.php?id=$<?php echo $id; ?>");
            exit();
        } else {
            // Jika gagal, tampilkan pesan error
            echo "Data gagal diubah : " . mysqli_error($conn);
        }
    } else {
        echo "Error: Missing POST data";
    }
} else {
    echo "Metode request tidak valid";
}
?>
