<?php

    session_start();
    require_once "../classes/AccountService.php";
    require_once "../classes/Sanitize.php";
    $signup = new AccountService;
   

    if(isset($_POST['btn'])){

       $firstname = Sanitize::clean($_POST['fname']);
       $lastname = Sanitize::clean($_POST['lname']);
       $email = $_POST['email'];
       $password = ($_POST['password']);
       $conpassword = ($_POST['conpassword']);
       $checked = isset($_POST['checkbox']) ? $_POST['checkbox']:"";
       

       if(empty($firstname) || empty($lastname) || empty($password)){
            $_SESSION['error'] = "All fields are required";
            header("location:../signup.php");
            exit;
        }

        if(strlen($password) < 8 ){
            $_SESSION['error'] = "Password has to be a minimum of 8 characters";
            header("location:../signup.php");
            exit;
        }

        if($checked != 'checked'){
            $_SESSION['error'] = "Please Agree to the Terms and Policy";
            header("location:../signup.php");
            exit;
        }
        
        if($password != $conpassword){
            $_SESSION['error'] = "Both passwords must be the same";
            header("location:../signup.php");
            exit;
        }

           $done = $signup->insert_data($firstname,$lastname,$email,$password);
           if(!$done){
             $_SESSION['error'] = "Unable to create account";
             header("location:../signup.php");
            exit;
        }

        header("location:login.php");
        exit;






    }else{
        header("location:../signup.php");
        exit;
    }

    

?>

