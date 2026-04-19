<?php
    require_once "Db.php";
    class Payment extends Db
    {
        
        private $dbconn;
    
        public function __construct()
        {
            $this->dbconn = $this->connect();
        
        }

         public function get_all_users_payment_details(){
            try{
                    $sql = "SELECT * FROM payments JOIN order_items ON payment_order_id = order_itemsid JOIN users ON order_items.order_user_id = users.user_id JOIN tickets ON order_items.order_ticketid = tickets.ticket_id  INNER JOIN ticket_types ON tickets.ticket_typeid = ticket_types.ticket_typeid JOIN events ON tickets.ticket_event_id = events.event_id ORDER BY order_created_at DESC";
                    $stmt = $this->dbconn->prepare($sql);
                    $stmt->execute();
                    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    return $data;
            }catch(PDOException $e){
                // echo  $e->getMessage();
                return false;
            }
        }


    }



?>

