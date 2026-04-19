<?php
    require_once __DIR__ . '/../vendor/autoload.php';
    use chillerlan\QRCode\{QRCode, QROptions};
    require_once "Db.php";
   
    class Ticket extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

        public function alltickets(){
                try{
                $sql = "SELECT ticket_event_id FROM tickets WHERE ticket_status = 'active'";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute();
                $ticket = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $ticket;
            }catch(PDOException $e){
                // echo  $e->getMessage();
                return false;
            }
        }

       public function generate_qr_markup($ticketToken) {
        $options = new QROptions([
            'version'    => 5,
            'outputType' => 'svg', 
            'eccLevel'   => 1,    
        ]);

        
        $verificationUrl = "https://yourdomain.com/verify.php?token=" . urlencode($ticketToken);

   
        $qrcode = new QRCode($options);
        return $qrcode->render($verificationUrl);
    }

        public function insert_ticket($tui, $ts, $tti, $tei, $ta, $tqa ){
          try{
            $sql = "INSERT INTO tickets(tickets_userid, ticket_status, ticket_typeid, ticket_event_id, ticket_amount, ticket_qtyavailable ) VALUES(?,?,?,?,?,?)";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$tui, $ts, $tti,$tei,$ta, $tqa]);
            $id = $this->dbconn->lastInsertId();
            return $id;
          }catch(PDOException $e){
            // echo  $e->getMessage();
            return false;
          }

        }

        public function disable_ticket($ticketid){
            try{
                $sql = "UPDATE tickets SET ticket_status='inactive' WHERE ticket_id = ?";
                $stmt= $this->dbconn->prepare($sql);
                $resp = $stmt->execute([$ticketid]);
                return $resp;
            }catch(PDOException $e){
                // echo  $e->getMessage();
                return false;
            }
        }

         public function show_user_tickets($user_id){
          try{
            $sql = "SELECT * FROM `events` JOIN users ON events.event_userid = users.user_id JOIN tickets ON tickets.ticket_event_id = events.event_id JOIN venues ON events.event_venue_id = venues.venue_id WHERE users.user_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$user_id]);
            $myticket = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $myticket;
          }catch(PDOException $e){
            // echo $e->getMessage();
            return false;
          }
        }

          public function buy_ticket($ticket_event_id){
             try{
                $sql = "SELECT e.*, t.*, tt.* FROM events e INNER JOIN tickets t ON e.event_id = t.ticket_event_id INNER JOIN ticket_types tt ON t.ticket_typeid = tt.ticket_typeid WHERE t.ticket_status = 'active' AND t.ticket_event_id = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$ticket_event_id]);
                $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
                return $ticket;
            }catch(PDOException $e){
              // echo  $e->getMessage();
              return false;
            }
        }

         public function get_ticket_details($id){
            try{
                $sql = " SELECT * FROM events JOIN tickets ON event_id = ticket_event_id WHERE tickets.ticket_id = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$id]);
                $record = $stmt->fetch(PDO::FETCH_ASSOC);
                return $record;
            }catch(PDOException $e){
                return false;
            }
        }

        public function show_user_ticket_data($ticketeventid){
                try{
                    $sql = " SELECT * FROM events JOIN tickets ON event_id = ticket_event_id JOIN venues ON event_venue_id = venue_id WHERE tickets.ticket_event_id = ?";
                    $stmt = $this->dbconn->prepare($sql);
                    $stmt->execute([$ticketeventid]);
                    $myticket = $stmt->fetch(PDO::FETCH_ASSOC);
                    return $myticket;
                }catch(PDOException $e){
                    // echo $e->getMessage();
                    return false;
                }
            }


        public function select_tickettype(){
             try{
                $sql = "SELECT * FROM ticket_types";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute();
                $tickettype = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $tickettype;
          }catch(PDOException $e){
            // echo  $e->getMessage();
            return false;
          }

        }

      
        public function generate_individual_tickets($order_itemsid, $quantity) {
            try{       
            $sql = "INSERT INTO event_tickets (order_itemsid, unique_qr_token) VALUES (?, ?)";
            $stmt = $this->dbconn->prepare($sql); 
            
         
            for ($i = 0; $i < $quantity; $i++) {
                $unique_qr_token = bin2hex(random_bytes(16));
                $stmt->execute([$order_itemsid, $unique_qr_token]);
            }
            return true;

            }catch(PDOException $e){
                // echo  $e->getMessage();
                return false;
            }
        }

        public function get_individual_user_tickets($user_id){
    try {
        $sql = "SELECT 
                    et.unique_qr_token,
                    et.is_scanned,
                    o.order_referenceid,
                    o.order_status,
                    o.order_totalamount,
                    o.order_created_at AS payment_paidat,
                    e.event_title,
                    tt.ticket_typename
                FROM event_tickets et
                JOIN order_items o ON et.order_itemsid = o.order_itemsid
                JOIN tickets t ON o.order_ticketid = t.ticket_id
                JOIN events e ON t.ticket_event_id = e.event_id
                JOIN ticket_types tt ON t.ticket_typeid = tt.ticket_typeid
                WHERE o.order_user_id = ? AND o.order_status = 'Paid'
                ORDER BY o.order_created_at DESC";
                
        $stmt = $this->dbconn->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        echo $e->getMessage();
        return false;
    }
}

    public function update_full_ticket_data($venue_id, $venuename, $venueaddress, $venuestateid,$event_id, $eventtitle, $eventdescription, $eventcategory, $eventdate, $eventstarttime, $eventendtime, $ticket_id, $tickettypes, $ticketprice, $ticketqty){
          try {
           $this->dbconn->beginTransaction();
        $sql1 = "UPDATE venues 
                 SET venue_name = ?, venue_address = ?, venue_state_id = ?
                 WHERE venue_id = ?";
        $stmt1 = $this->dbconn->prepare($sql1);
        $stmt1->execute([$venuename, $venueaddress, $venuestateid, $venue_id]);

       
        $sql2 = "UPDATE events 
                 SET event_title = ?, event_description = ?, event_categoryid = ?, 
                     event_date = ?, event_starttime = ?, event_endtime = ?
                 WHERE event_id = ?";
        $stmt2 = $this->dbconn->prepare($sql2);
        $stmt2->execute([
            $eventtitle, $eventdescription, $eventcategory,
            $eventdate, $eventstarttime, $eventendtime,
            $event_id
        ]);

      
        $sql3 = "UPDATE tickets 
                 SET ticket_typeid = ?, ticket_amount = ?, ticket_qtyavailable = ?
                 WHERE ticket_id = ?";
        $stmt3 = $this->dbconn->prepare($sql3);
        $stmt3->execute([$tickettypes, $ticketprice, $ticketqty, $ticket_id]);
        $this->dbconn->commit();
        return true;

    } catch (PDOException $e) {
        $this->dbconn->rollBack();
        return false;
    }

    }
    

       public function update_ticket_qty_after_purchase( $newqty, $ticketid){
        try{
            $sql = "UPDATE tickets 
                SET ticket_qtyavailable = ticket_qtyavailable - ? 
                WHERE ticket_id = ? AND ticket_qtyavailable >= ?";
            $stmt= $this->dbconn->prepare($sql);
            $resp = $stmt->execute([$newqty, $ticketid, $newqty]);
            return $stmt->rowCount() > 0;
        }catch(PDOException $e){
             echo  $e->getMessage();
            return false;
        }   



  }

    }


