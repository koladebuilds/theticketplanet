<?php
    session_start();
    require_once "userguard.php";
    require_once "classes/Payment.php";
     require_once "classes/Order.php";
        require_once "classes/Ticket.php";

    $o = new Order;
    $t = new Ticket;
    $p = new Payment;
   
  

    $ref = $_GET['reference'] ?? $_SESSION['reference'] ?? null;

    if(!$ref){
        $_SESSION['error'] = "No reference provided for payment verification.";
        header("Location:usertickets.php");
        exit;
    }
    
   $apirsp = $p->paystack_verify_payment($ref);
    $pay_meta = json_encode($apirsp);
 
    $pay_status = 'failed'; 
  
    if ($apirsp && isset($apirsp->status) && $apirsp->status === true) {
        
        $actual_transaction_status = $apirsp->data->status;

        if ($actual_transaction_status === 'success') {
            $pay_status = 'paid';

            $order_deets =  $o->get_order_details($_SESSION['reference']);
          if($order_deets) {
                $orderqty = $order_deets['order_itemsqty'];
                $ticket_id = $order_deets['order_ticketid'];

               
                $inventoryupdated = $t->update_ticket_qty_after_purchase($orderqty, $ticket_id);           
                
                if($inventoryupdated){
                    $_SESSION['success'] = "Ticket purchased successfully!";   
                    $order_itemsid = $order_deets['order_itemsid'];
                    $individual_tickets = $t->generate_individual_tickets($order_itemsid, $orderqty); 
                    if(!$individual_tickets){
                        $_SESSION['error'] = "Payment was successful but we couldn't generate your tickets. Please contact support with your transaction reference.";
                    }
                } else {
                    $_SESSION['error'] = "Payment was successful but ticket sold out. Please contact support with your transaction reference.";
                }
            } else {
                 $_SESSION['error'] = "Payment successful, but we couldn't find the original order in our system.";
            }

        } elseif ($actual_transaction_status === 'pending') {
            $pay_status = 'pending';
            $_SESSION['error'] = "Your payment is currently pending confirmation.";

        } else {
            $pay_status = 'failed';
            $_SESSION['error'] = "Payment failed or was canceled.";
        }

    } else {
       
        $_SESSION['error'] = "Could not verify payment status with Paystack.";
    }

    

    $p->update_payment($pay_status, $pay_meta, $ref);
    header("Location:usertickets.php");
    exit;
?>
