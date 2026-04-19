
<?php

    require_once "config.php";

    class Db
    {
        public $dbhost = DBHOST;
        public $dbname = DBNAME;
        public $dbuser = DBUSER;
        public $dbpass = DBPASS;

        function connect(){
            $dsn = "mysql:host=$this->dbhost;dbname=$this->dbname";
            $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
            try{
                return new PDO($dsn,$this->dbuser,$this->dbpass,$options);
            }catch(PDOException $e){
                return false;
            }catch(Exception $e){
                return false;
            }
        }

    }
