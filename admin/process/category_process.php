<?php
    session_start();
    require_once "../classes/Sanitize.php";
    require_once "../classes/Category.php";
    require_once "../admin_guard.php";
    
   
    $c = new Category;
    $eventcategory = $_POST['categoryname'];

    
     if(empty($eventcategory)){
            $response = [
            "status" => false, 
            "message" => "Type out Category name"
        ];
        echo json_encode($response);
        exit();
    }

    $categoryinserted = $c->insert_category($eventcategory);
    if($categoryinserted){
        $response = [
            "status" => true, 
            "message" => "Category Created Successfully",
            "new_id" => $categoryinserted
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
