<?php 
    session_start();
    require_once "../classes/Category.php";
    require_once "../admin_guard.php";
    $category = new Category;


    if(!isset($_POST['categoryId']) || empty($_POST['categoryId'])){
        $response = [
            "status" => false, 
            "message" => "User ID is required"
        ];
        echo json_encode($response);
        exit();
    }

    $eventcategoryid = $_POST['categoryId'];
    $eventcategorydetails = $category->disable_event_category('disabled', $eventcategoryid);

    if($eventcategorydetails){
        $response = [
            "status" => true, 
            "message" => "Category Disabled Successfully"
        ];
        echo json_encode($response);
        exit();
    }else{
        $response = [
            "status" => false, 
            "message" => "Unable to Disable category Currently"
        ];
        echo json_encode($response);
        exit();
    }
