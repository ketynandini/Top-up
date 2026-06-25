<?php
session_start();
include 'koneksi.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $username = mysqli_real_escape_string($conn, $username);
        $password = mysqli_real_escape_string($conn, $password);

        $sql = "SELECT * FROM db_user WHERE (username='$username') AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $row['email'];
            $_SESSION['no_handphone'] = $row['no_handphone'];
            $_SESSION['password'] = $row['password'];
        } else {
            // Menyimpan pesan kesalahan ke dalam session
            // $_SESSION['error'] = "Email atau Password salah";
            // Mengarahkan kembali ke halaman login
            header("Location:home.php");
            exit();
        }
    }
    if (isset($_SESSION['username'])) { ?>
        <script>
            // alert('Login Success');
            setTimeout(function() {
                window.location.href = 'home.php';
            }, 500);
        </script>
    <?php
    } ?> 
<?php if (isset($_SESSION['error'])): ?>
    <script>alert('<?= $_SESSION['error']; ?>');</script>
    <?php 
    unset($_SESSION['error']); 
    endif; 
?>