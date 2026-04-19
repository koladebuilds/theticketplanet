<?php
      if(!isset($_SESSION['admin_online'])){
        $_SESSION['error'] = "You need to login to access this page";
        header("location:login.php");
        exit;
    }
?>