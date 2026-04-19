<?php

    require_once "Db.php";

    class Category extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }
        
        public function select_categories(){
            try{
                $sql = "SELECT * FROM category WHERE category_status = 'enabled' ORDER BY category_name ASC limit 6";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute();
                $category = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $category;
            }catch(PDOException $e){
                //echo $e->getMessage();
                return false;
            }

        }
    } 
