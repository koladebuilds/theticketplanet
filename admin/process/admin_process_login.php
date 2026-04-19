<?php
    //echo password_hash("admin123", PASSWORD_DEFAULT);

    
    session_start();
    require_once "../classes/Sanitize.php";
    require_once "../classes/AdminAccountService.php";
     $log = new AdminAccountService;
    if(isset($_POST['btn'])){
        $email = Sanitize::clean($_POST['email']);
        $password = Sanitize::clean($_POST['password']);
        
        if(empty($email) || empty($password)){
            $_SESSION['error'] = "both fields are required";
            header("Location:../login.php");
            exit();
        }

         $res = $log->log_in($email,$password);
        if($res == false){
           header("Location:../login.php");
           exit();
        }else{
             $_SESSION['admin_online'] = $res;
             header("Location:../dashboard.php");
             exit();
        }
                
       

            
        
      
        
    }else{
        header("Location:../login.php");
    }


?>