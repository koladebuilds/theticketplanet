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

    if(!isset($_POST['currentpassword'])){
        $response = ["status" => false, "message" => "Pls submit the form"];
        echo Json_encode($response);
        exit(); 
    }

    $currentpassword = Sanitize::clean($_POST['currentpassword']);
    $newpassword = Sanitize::clean($_POST['newpassword']);
    $confirmpassword = Sanitize::clean($_POST['confirmpassword']);

    if(empty($currentpassword) || empty($newpassword) || empty($confirmpassword)){
        $response = ["status" => false, "message" =>"All fields are required"];
        echo Json_encode($response);
        exit();
    }

      if(strlen($newpassword) < 8 ){
            $_SESSION['error'] = "Password has to be a minimum of 8 characters";
            header("location:../signup.php");
            exit;
        }

     if($newpassword != $confirmpassword){
            $_SESSION['error'] = "Both passwords must be the same";
            header("location:../signup.php");
            exit;
        }

    $update = $account->update_password($_SESSION['user_online'], $currentpassword, $newpassword);
    
    echo Json_encode($update);
    exit();


?>