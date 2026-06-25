<?php
      session_start();
      session_destroy();
      header("Location:sign-in_sign-in-up.php");
?>