<?php 
    session_start();
    require_once "../userguard.php";
    require_once "../classes/Order.php";
   require_once "../classes/Payment.php";

    $o = new Order;
     $p = new Payment;

    if(!isset($_SESSION['reference'])){
        $_SESSION['error'] = "Follow the Ticket purchase steps.";
        header("location:../purchase_ticket");
        exit;
    }

   
    $order_deets =  $o->get_order_details($_SESSION['reference']);

    $orderid = $order_deets['order_itemsid'];
    $amount = $order_deets['order_totalamount'];
    $email = $order_deets['user_email'];


    $inserted = $p->insert_payment($orderid, $_SESSION['reference'], $amount);
    
    $apirsp = $p->paystack_initialize_payment($amount,$email,$_SESSION['reference']);


    $status = $apirsp->status;
    if($status){
        $auth_url = $apirsp->data->authorization_url;
        header("location:$auth_url");
        exit;
    }else{
        $_SESSION['error'] = "API Error: ".$apirsp->message;
        header("location:../purchase_ticket.php");
        exit;
    }

   
?>