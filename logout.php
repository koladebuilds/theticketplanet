<?php
    session_start();
    require_once "classes/AccountService.php";
    $log = new AccountService;
     $log->logout();
    header("location:index.php");
    exit();

?>