<?php 

     require_once "Db.php";

    class Order extends Db
    {

        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

        public function place_order($userid, $ticketId, $ticketquantity,  $ref, $amount){
            try{
                $userid = (int)$userid;
               
                $sql = "INSERT INTO order_items(order_user_id, order_ticketid, order_itemsqty,  order_referenceid, order_totalamount) VALUES (?,?,?,?,?)";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$userid, $ticketId, $ticketquantity,  $ref, $amount]);
                return $this->dbconn->lastInsertId();
            }catch(PDOException $e){
                //echo  $e->getMessage();
                return false;
            }
        }

          public function get_order_details($ref){
            try{
                    $sql = "SELECT * FROM order_items JOIN tickets ON order_items.order_ticketid = tickets.ticket_id JOIN users ON order_user_id = user_id JOIN events ON tickets.ticket_event_id = events.event_id  WHERE order_referenceid=?";
                    $stmt = $this->dbconn->prepare($sql);
                    $stmt->execute([$ref]);
                    $data = $stmt->fetch(PDO::FETCH_ASSOC);
                    return $data;
            }catch(PDOException $e){
               // echo $e->getMessage();
                return false;
            }
        }
    }