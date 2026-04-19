<?php
session_start();
if(isset($_SESSION['admin_online'])){
    header("Location:dashboard.php");
    exit;
}else{
    header("Location:login.php");
    exit;
}

?>