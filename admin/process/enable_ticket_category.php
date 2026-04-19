<?php 
    session_start();
    require_once "../classes/Ticket.php";
    require_once "../admin_guard.php";
    $ticket = new Ticket;


    if(!isset($_POST['categoryId']) || empty($_POST['categoryId'])){
        $response = [
            "status" => false, 
            "message" => "User ID is required"
        ];
        echo json_encode($response);
        exit();
    }

    $ticketcategoryid = $_POST['categoryId'];
    $ticketcategorydetails = $ticket->enable_ticket_category('enabled', $ticketcategoryid);

    if($ticketcategorydetails){
        $response = [
            "status" => true, 
            "message" => "Category Enabled Successfully"
        ];
        echo json_encode($response);
        exit();
    }else{
        $response = [
            "status" => false, 
            "message" => "Unable to enable category Currently"
        ];
        echo json_encode($response);
        exit();
    }
