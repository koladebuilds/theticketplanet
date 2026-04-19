<?php
    require_once "Db.php";
    class Payment extends Db
    {
        
        private $dbconn;
        private $callback;

        public function __construct()
        {
            $this->dbconn = $this->connect();
            $this->callback = "http://localhost/ticketplanet/paystack_landing.php";
        }

         public function get_payment_details($userid){
            try{
                    $sql = "SELECT * FROM payments JOIN order_items ON payment_order_id = order_itemsid JOIN users ON order_items.order_user_id = users.user_id JOIN tickets ON order_items.order_ticketid = tickets.ticket_id  INNER JOIN ticket_types ON tickets.ticket_typeid = ticket_types.ticket_typeid JOIN events ON tickets.ticket_event_id = events.event_id  WHERE order_items.order_user_id=? ORDER BY order_created_at DESC";
                    $stmt = $this->dbconn->prepare($sql);
                    $stmt->execute([$userid]);
                    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    return $data;
            }catch(PDOException $e){
                // echo  $e->getMessage();
                return false;
            }
        }

        public function update_payment($pay_status,$pay_meta, $pay_ref){
            try{
                    $sql = "UPDATE payments SET payment_status=?, payment_meta=? WHERE payment_reference=?";
                    $stmt = $this->dbconn->prepare($sql);
                    $stmt->execute([$pay_status,$pay_meta, $pay_ref]);

                     $sql2 = "UPDATE order_items SET order_status=? WHERE order_referenceid=?";
                    $stmt2 = $this->dbconn->prepare($sql2);
                    $stmt2->execute([$pay_status, $pay_ref]);

                    return true;


            }catch(PDOException $e){
                // echo  $e->getMessage();
                return false;
            }
        }

        public function insert_payment($orderid, $ref, $amount){
            try{
                    $sql = "INSERT INTO payments(payment_order_id, payment_reference,payment_amount, payment_status) VALUES(?,?,?,?)";
                    $stmt = $this->dbconn->prepare($sql);
                    $stmt->execute([$orderid, $ref, $amount, "pending"]);
                    return $this->dbconn->lastInsertId();
            }catch(PDOException $e){
                 // echo  $e->getMessage();
                return false;
            }
        }

        public function paystack_initialize_payment($amount, $email, $ref){
             $url = "https://api.paystack.co/transaction/initialize";
                $fields = [
                    "email" => $email,
                    "amount" => $amount*100,
                    "reference" => $ref,
                    "callback_url" => $this->callback,
                ];
                $headers = [
                        "Authorization: Bearer sk_test_08a0fdeb3b7d24016ee7c442c777adb9de93bf2f",
                        "Cache-Control: no-cache",
                        "Content-type: application/json"
                ];
            try{
               
               $ch = curl_init($url);

              
                 curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');

                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                 curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

              
                $apiresponse = curl_exec($ch);
 
                if($apiresponse){
                    curl_close($ch);
                    return json_decode($apiresponse);
                }else{
                    $r = curl_error($ch);
                    $_SESSION['error'] = $r;
                    return false;
                }

            }catch(Exception $e){
                $_SESSION['error'] = "Error Connecting to APi";
                return false;
            }
        }


         public function paystack_verify_payment($ref){
             $url = "https://api.paystack.co/transaction/verify/$ref";
                $headers = [
                        "Authorization: Bearer sk_test_08a0fdeb3b7d24016ee7c442c777adb9de93bf2f",
                        "Cache-Control: no-cache",
                        "Content-type: application/json"
                ];
            try{
              
               $ch = curl_init($url);

             
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                 curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

           
                $apiresponse = curl_exec($ch);
                if($apiresponse){
                    curl_close($ch);
                    return json_decode($apiresponse);
                }else{
                    $r = curl_error($ch);
                    $_SESSION['error'] = $r;
                    //echo $r;
                    return false;
                }

            }catch(Exception $e){
                $_SESSION['error'] = "Error Connecting to APi";
                return false;
            }
        }
    }



?>

