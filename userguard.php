<?php
      if(!isset($_SESSION['user_online'])){
        $_SESSION['error'] = "You need to login to access this page";
        header("Location:login.php");
        exit;
    }
?>