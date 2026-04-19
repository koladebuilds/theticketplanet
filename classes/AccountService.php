<?php

    require_once "Db.php";
   
    class AccountService extends Db
    {
        private $dbconn;
        public function __construct(){
            $this->dbconn = $this->connect();
        }

        public function log_in($email,$password){
            try{
                $sql = "SELECT * FROM users WHERE user_email = ?";
                //prepare
                $stmt = $this->dbconn->prepare($sql);
                //execute
                $stmt->execute([$email]);
                //return
                $res = $stmt->fetch(PDO::FETCH_ASSOC);
                if($res){
                    $dbpassword = $res['user_password'];
                    $check = password_verify($password, $dbpassword);
                    if($check){
                        return $res['user_id'];
                    }else{
                        $_SESSION['error'] = "Incorrect Details";
                        header("Location:../login.php");
                        exit;

                    }

                }else{
                    $_SESSION['error'] = "Incorrect Details";
                    header("Location:../login.php");
                }
                
            }catch(PDOException $e){
                return false;
            }
           
        }

       public function update_password($userid, $currentpassword, $newpassword) {
        try {
            $stmt = $this->dbconn->prepare("SELECT user_password FROM users WHERE user_id = ?");
            $stmt->execute([$userid]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                return ["status" => false, "message" => "User not found."];
            }

            $hashedpasswordindb = $row['user_password'];

          
            if (!password_verify($currentpassword, $hashedpasswordindb)) {
                return ["status" => false, "message" => "Incorrect current password."];
            }


            $newHashedPassword = password_hash($newpassword, PASSWORD_DEFAULT);

            $updatestmt = $this->dbconn->prepare("UPDATE users SET user_password = ? WHERE user_id = ?");
            $updatestmt->execute([$newHashedPassword, $userid]);
            $success = $updatestmt->execute([$newHashedPassword, $userid]);

            if ($success) {
                return ["status" => true, "message" => "Password updated successfully."];
            } else {
                return ["status" => false, "message" => "Failed to update password."];
            }

        }catch (PDOException $e){
            error_log("Password Update Error: " . $e->getMessage());
            return ["status" => false, "message" => "A system error occurred."];
        }
    }

         public function logout(){
            unset($_SESSION['user_online']);
            session_destroy();
        }

        public function insert_data($fn,$ln,$em,$p){
            try{
            $sql = "INSERT INTO users(user_firstname,user_lastname,user_email,user_password) VALUES (?,?,?,?)";
            $stmt = $this->dbconn->prepare($sql);
            $hashed = password_hash($p, PASSWORD_DEFAULT);
             $stmt->execute([$fn,$ln,$em,$hashed]);
            $res = $this->dbconn->lastInsertId();
            return $res;
            }catch(PDOException $e){
                //echo  $e->getMessage();
                return false;
            }
        }

        public function get_user($userid){
          try{
            $sql = "SELECT * FROM users WHERE user_id = ?";
            $stmt = $this->dbconn->prepare($sql);
            $stmt->execute([$userid]);
            $details = $stmt->fetch(PDO::FETCH_ASSOC);
            return $details; 

          }catch(PDOException $e){
            return false;
          }
        }


        public function select_state(){
             try{
                $sql = "SELECT * FROM state";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute();
                $state = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $state;
          }catch(PDOException $e){
            // echo  $e->getMessage();
            return false;
          }

        }

          public function save_filename($filename, $userid) {
            try{
                $sql="UPDATE users SET usr_image=? WHERE usr_id=?";
                $stmt=$this->dbconn->prepare($sql);
                $res=$stmt->execute([$filename, $userid]);
                return $res;
            }catch(PDOException $e) {
                //echo $e->getMessage(); die;
                return false;
            }
        }

           public function update_profile($fname, $lastname, $phonenumber, $userid){
            try{
                $sql = "UPDATE users set user_firstname=?, user_lastname=?, user_phone=? WHERE user_id=?";
                $stmt = $this->dbconn->prepare($sql);
                $stmt->execute([$fname, $lastname, $phonenumber, $userid]);
                return true;
            }catch(PDOException $e){
                echo $e->getMessage();
                return false;
            }
        }



      
    }


