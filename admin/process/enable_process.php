<?php
    session_start();
    require_once "../admin_guard.php";
    require_once "../classes/Ticket.php";
    $t = new Ticket;

    if(!isset($_GET['id'])){
        header("Location:../login.php");
        exit;
    }

       // echo "</pre>";
    //     print($userid);
    // echo "</pre>";

    $userid   = $_GET['id'];

    $enabled = $t->enable_ticket($userid);
    if($enabled){
        header("Location:../dashboard.php");
        exit;
    }
 


?>