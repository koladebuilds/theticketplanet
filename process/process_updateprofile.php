<?php
    session_start();
    require_once "../classes/Sanitize.php";
    require_once "../classes/Accountservice.php";

    $account = new AccountService;

    if(!isset($_SESSION['user_online'])){
        $response = ["status" => false, "message" => "Invalid Access"];
        echo Json_encode($response);
        exit();
    }

    if(!isset($_POST['phone'])){
        $response = ["status" => false, "message" => "Pls submit the form"];
        echo Json_encode($response);
        exit(); 
    }

    $firstname = Sanitize::clean($_POST['firstname']);
    $lastname = Sanitize::clean($_POST['lastname']);
    $phonenumber = preg_replace('/[^0-9+]/', '', $_POST['phone']);
   
    if(empty($firstname) || empty($lastname) || empty($phonenumber)){
         $response = ["status" => false, "message" =>"All fields are required"];
        echo Json_encode($response);
        exit();
    }

    $check = $account->update_profile($firstname, $lastname, $phonenumber, $_SESSION['user_online']);
    if($check == true){
        $response = ["status" => true, "message" =>"Profile updated Successfully"];
        echo Json_encode($response);
        exit();
    }else{
        $response = ["status" => false, "message" =>"Error updating profile"];
        echo Json_encode($response);
        exit();
    }



?>