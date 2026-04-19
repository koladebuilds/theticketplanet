<?php
    require_once "Db.php";

    class Event extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

          public function select_event(){
             try{
                $sql = "SELECT * FROM `events` JOIN users ON events.event_userid = users.user_id JOIN tickets ON tickets.ticket_event_id = events.event_id";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute();
                $eventdeets = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $eventdeets;
          }catch(PDOException $e){
            echo  $e->getMessage();
            return false;
          }

        }

    }
