<?php

    require_once "Db.php";

    class Event extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

          public function display_eventonindex(){
             try{
                $sql = "SELECT * FROM events JOIN tickets ON events.event_id = tickets.ticket_event_id WHERE tickets.ticket_status = 'active' ORDER BY events.event_id ASC LIMIT 4;";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute();
                $eventss = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $eventss;
            }catch(PDOException $e){
              //echo  $e->getMessage();
              return false;
            }

        }

         public function display_eventsonsearchpage(){
             try{
                $sql = "SELECT * FROM events JOIN tickets ON events.event_id = tickets.ticket_event_id WHERE tickets.ticket_status = 'active'";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute();
                $eventss = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $eventss;
            }catch(PDOException $e){
              //echo  $e->getMessage();
              return false;
            }

        }

        public function insert_eventdetails( $eui, $evi, $et , $ed, $eci, $eda, $ess, $eet, $eb){
          try{
            $sql = "INSERT INTO events(event_userid, event_venue_id,event_title, event_description, event_categoryid, event_date,event_starttime, event_endtime, event_banner ) VALUES(?,?,?,?,?,?,?,?,?)";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([ $eui, $evi, $et, $ed, $eci, $eda, $ess, $eet, $eb]);
            $id = $this->dbconn->lastInsertId();
            return $id;
          }catch(PDOException $e){
            // echo  $e->getMessage();
            return false;
          }

        }

        public function display_event_category(){
              try{
            $sql = "SELECT * FROM `category`";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute();
            $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $details; 

          }catch(PDOException $e){
            return false;
          }
        }



        public function allevents(){
        try{
            $sql = "SELECT event_id FROM events e JOIN tickets t ON e.event_id = t.ticket_event_id";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute();
            $ticket = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $ticket;
        }catch(PDOException $e){
            // echo  $e->getMessage();
            return false;
        }


        }

         public function select_eachevents($eventid){
             try{
                $sql = "SELECT * FROM events JOIN tickets ON event_id = ticket_event_id JOIN venues ON event_venue_id = venue_id WHERE events.event_id = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$eventid]);
                $eventss = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $eventss;
            }catch(PDOException $e){
              // echo  $e->getMessage();
              return false;
            }

        }

        

      
    }

