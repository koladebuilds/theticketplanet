<?php

    require_once "Db.php";

    class Ticket extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

          public function enable_ticket($ticketid){
          try{
            $sql = "UPDATE `tickets` SET `ticket_status`='active' WHERE ticket_id = ?";
            $stmt= $this->dbconn->prepare($sql);
            $stmt->execute([$ticketid]);
            return $stmt;
          }catch(PDOException $e){
            echo  $e->getMessage();
            return false;
          }
        }

         public function disable_ticket($ticketid){
            try{
                $sql = "UPDATE `tickets` SET `ticket_status`='inactive' WHERE ticket_id = ?";
                $stmt= $this->dbconn->prepare($sql);
                $res = $stmt->execute([$ticketid]);
                return $res;
            }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
            }
        }

      

        public function insert_tickettype($tickettype){
           try{
                $sql = "INSERT INTO ticket_types(ticket_typename) VALUES (?)";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$tickettype]);
                $id = $this->dbconn->lastInsertId();
                return $id;
           }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
           }
        }

        public function disable_ticket_category($disabled, $ticketcategoryid){
            try{
                $sql = "UPDATE ticket_types SET tickettype_status = ? WHERE ticket_typeid = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$disabled, $ticketcategoryid]);
                return $stmt->rowCount() > 0;
           }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
           }
        }

          public function enable_ticket_category($enabled, $ticketcategoryid){
            try{
                $sql = "UPDATE ticket_types SET tickettype_status = ? WHERE ticket_typeid = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$enabled, $ticketcategoryid]);
                return $stmt->rowCount() > 0;
           }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
           }
        }


        public function display_tickettypes(){
              try{
            $sql = "SELECT * FROM `ticket_types`";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute();
            $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $details; 

          }catch(PDOException $e){
            return false;
          }
        }
    }