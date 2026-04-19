<?php

    require_once "Db.php";
   
    class AdminAccountService extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

        public function log_in($adminemail,$adminpassword){
            try{
                $sql = "SELECT * FROM `admin` WHERE admin_email = ?";
                //prepare
                $stmt = $this->dbconn->prepare($sql);
                //execute
                $stmt->execute([$adminemail]);
                //return
                $res = $stmt->fetch(PDO::FETCH_ASSOC);
                if($res){
                    $dbpassword = $res['admin_password'];
                    $check = password_verify($adminpassword, $dbpassword);
                    if($check){
                        return $res['admin_id'];
                    }else{
                        $_SESSION['error'] = "password is incorrect";
                        header("Location:../login.php");
                        exit;

                    }

                }else{
                    $_SESSION['error'] = "email is incorrect";
                    header("Location:../login.php");
                }
                
            }catch(PDOException $e){
                return false;
            }
           
        }

         public function adminlogout(){
            unset($_SESSION['user_online']);
            session_destroy();
        }

         public function get_user($adminid){
          try{
            $sql = "SELECT * FROM `admin` WHERE admin_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$adminid]);
            $details = $stmt->fetch(PDO::FETCH_ASSOC);
            return $details; 

          }catch(PDOException $e){
            return false;
          }
        }
        

        

      
      
    }

    // $po = new AdminAccountService;
    // $res = $po->insert_tickettype("VIP");
    //     echo "<pre>";
    //         print_r($res);
    //     echo "</pre>";
       
   
    
