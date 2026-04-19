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

    $disabled = $t->disable_ticket($userid);
    if($disabled){
        header("Location:../dashboard.php");
        exit;
    }
 


?>