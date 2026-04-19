<?php
    session_start();
    require_once "../classes/Sanitize.php";
    require_once "../classes/AccountService.php";
     $log = new AccountService;
    if(isset($_POST['btn'])){
        $email = Sanitize::clean($_POST['email']);
        $password = Sanitize::clean($_POST['password']);
        
        if(empty($email) || empty($password)){
            $_SESSION['error'] = "both fields are required";
            header("location:../login.php");
            exit();
        }

         $res = $log->log_in($email,$password);
        if($res == false){
           header("location:../login.php");
           exit();
        }else{
             $_SESSION['user_online'] = $res;
             header("location:../index.php");
             exit();
        }
                
       

            
        
      
        
    }else{
        header("location:../login.php");
    }

?>