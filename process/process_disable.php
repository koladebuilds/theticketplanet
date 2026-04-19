<?php
    session_start();
    require_once "../userguard.php";
    require_once "../classes/Ticket.php";
    $t = new Ticket;


    if(!isset($_POST['disable'])){
        header("location:../index.php");
        exit;
    }
 

    $id = $_POST['iddisable'];
   
    $disabled = $t->disable_ticket($id);
    if($disabled == true){
        header("location:../dashboard.php");
        exit;
    }

 


?>