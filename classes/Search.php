<?php
    require_once "Db.php";
    class Search extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

        
        public function search_event($searchTerm){
          try{
            $sql = "SELECT * FROM events JOIN tickets ON events.event_id = tickets.ticket_event_id WHERE event_title LIKE ? AND ticket_status = 'active'  ORDER BY event_title ASC";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute(['%' . $searchTerm . '%']);
            $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $events;

          }catch(PDOException $e){
            // echo $e->getMessage();
            return false;
          }
        }

        public function search_event_by_category($category){
          try{
            $sql = "SELECT * FROM events JOIN tickets ON events.event_id = tickets.ticket_event_id WHERE event_categoryid = ? AND ticket_status = 'active' ORDER BY event_title ASC";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$category]);
            $event = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $event;

          }catch(PDOException $e){
            // echo $e->getMessage();
            return false;
          }
        }

       

     }

