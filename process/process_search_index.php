<?php 
    session_start();
    require_once "../classes/AccountService.php";
    require_once "../classes/Sanitize.php";
    $account = new AccountService;

    if(isset($_GET['searchbtn'])){
          
        $searchterm = Sanitize::clean($_GET['search']);

        if(empty($searchterm)){
            header("location:../searchevents.php");
            exit;
        }else{
            header("location:../searchevents.php?search=".urlencode($searchterm));
            die;
        }
       
    }
      
    

?>