<?php 
    session_start();
    require_once "../classes/User.php";
    require_once "../admin_guard.php";
    $user = new User;


    if(!isset($_POST['id']) || empty($_POST['id'])){
        $response = [
            "status" => false, 
            "message" => "User ID is required"
        ];
        echo json_encode($response);
        exit();
    }

    $userid = $_POST['id'];
    $userdetails = $user->update_user_status('suspended', $userid);

    if($userdetails){
        $response = [
            "status" => true, 
            "message" => "User Suspended Successfully"
        ];
        echo json_encode($response);
        exit();
    }else{
        $response = [
            "status" => false, 
            "message" => "Unable to Suspend User Currently"
        ];
        echo json_encode($response);
        exit();
    }

