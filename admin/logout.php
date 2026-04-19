<?php
     session_start();
    require_once "classes/AdminAccountService.php";
    $log = new AdminAccountService;
     $log->adminlogout();
    header("Location:index.php");
    exit();

?>