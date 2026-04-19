<?php
    session_start();
    require_once "../classes/Sanitize.php";
    require_once "../classes/Ticket.php";
    require_once "../admin_guard.php";
    
   
    $t = new Ticket;
    $ticketcategory = $_POST['categoryname'];

    
     if(empty($ticketcategory)){
            $response = [
            "status" => false, 
            "message" => "Type out Category name"
        ];
        echo json_encode($response);
        exit();
    }

    $categoryinserted = $t->insert_tickettype($ticketcategory);
    if($categoryinserted){
        $response = [
            "status" => true, 
            "message" => "Category Created Successfully",
            "category_id" => $categoryinserted
        ];
        echo json_encode($response);
        exit();
    }else{
         $response = [
            "status" => false, 
            "message" => "Unable to create Category Currently"
        ];
        echo json_encode($response);
        exit();
    }



?>
