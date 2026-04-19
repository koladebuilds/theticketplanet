<?php
    require_once "Db.php";

    class Category extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

         public function insert_category($categoryname){
           try{
                $sql = "INSERT INTO category(category_name) VALUES (?)";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$categoryname]);
                $id = $this->dbconn->lastInsertId();
                return $id;
           }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
           }
        }

        public function display_category(){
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

        public function update_category($categorystatus, $categoryid){
            try{
                $sql = "UPDATE category SET category_name = ? WHERE category_id = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$categorystatus, $categoryid]);
                return $stmt->rowCount() > 0;
           }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
           }
        }

         public function disable_event_category($disabled, $eventcategoryid){
            try{
                $sql = "UPDATE category SET category_status = ? WHERE category_id = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$disabled, $eventcategoryid]);
                return $stmt->rowCount() > 0;
           }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
           }
        }

        
         public function enable_event_category($enabled, $eventcategoryid){
            try{
                $sql = "UPDATE category SET category_status = ? WHERE category_id = ?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$enabled, $eventcategoryid]);
                return $stmt->rowCount() > 0;
           }catch(PDOException $e){
                echo  $e->getMessage();
                return false;
           }
        }




    }
