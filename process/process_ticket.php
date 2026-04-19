<?php
    session_start();
    require_once "../userguard.php";
    require_once "../classes/AccountService.php";
    require_once "../classes/Ticket.php";
    require_once "../classes/Order.php";
    $t =  new Ticket;
    $o = new Order;
    $account = new AccountService;

   

    if(isset($_POST['btncheckout'])){
      
        
        $ticketid = $_POST['tickettype'];
        $ticketqty = $_POST['tickqty'];
        $ticket_event_id  = $_POST['ticketevent'];
      
     
       
        if(empty($_POST['tickqty'])){
            $_SESSION['error'] = "You have to type ticket quantity";
            header("Location:../purchase_ticket.php?ticket=$ticket_event_id");
            exit;
        }

        if(!isset($_POST['tickettype'])){
            $_SESSION['error'] = "Select a Ticket";
            header("Location:../purchase_ticket.php?ticket=$ticket_event_id");
            exit;
        }

          $ticketdetail = $t->get_ticket_details($ticketid);

           if(empty($ticketdetail)){
            $_SESSION['error'] = "The Ticket Id is not Valid";
            header("Location:../purchase_ticket.php?ticket=$ticket_event_id");
            exit;
        }
        
        $ref = uniqid();
        $_SESSION['reference'] = $ref;
    
        $amount = $ticketdetail['ticket_amount'];
        $totalprice = $amount *  $ticketqty;
         $userid  = $_SESSION['user_online'];

        $user_exists = $account->get_user($userid);
    if(!$user_exists){
        $_SESSION['error'] = "Invalid user session. Please log in again.";
        header("location:../login.php");
        exit;
    }
   
        $order = $o->place_order($userid,$ticketid, $ticketqty, $ref, $totalprice);
        
        if($order){
                header("location:../order_details.php");
                exit;
        }else{
            $_SESSION['error'] = "Error placing order. Try Again";
            header("location:../purchase_ticket.php?ticket=$ticket_event_id");
            exit;
        }

    }else{
        $_SESSION['error'] = "Select a Ticket Type";
        header("location:../purchase_ticket.php?ticket=$ticket_event_id");
        exit;
    }
?>