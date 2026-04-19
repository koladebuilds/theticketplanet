<?php
    require_once "Db.php";
    class Venue extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

        
       public function insert_venuedetails($vn, $va, $vsi ){
              try{
                $sql = "INSERT INTO venues(venue_name,venue_address,venue_state_id) VALUES(?,?,?)";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$vn, $va, $vsi]);
                $id = $this->dbconn->lastInsertId();
                return $id;
              }catch(PDOException $e){
                // echo  $e->getMessage();
                return false;
              }

        }

       

    }