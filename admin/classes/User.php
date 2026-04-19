<?php 
    require_once "Db.php";

    class User extends Db{
            private $dbconn;
            public function __construct(){
                $this->dbconn = $this->connect();
            }

            public function select_all_users(){
               try{
                    $sql = "SELECT * FROM users WHERE user_role = 'user'";
                    $stmt = $this->dbconn->prepare($sql);
                     $stmt->execute();
                     $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    return $res;
               }catch(PDOException $e){
                 echo $e->getMessage();
                 return false;
               }

            }

            public function update_user_status($status, $userid){
                try{
                    $sql = "UPDATE users SET user_status=? WHERE user_id=?";
                    $stmt = $this->dbconn->prepare($sql);
                    $res = $stmt->execute([$status, $userid]);
                    return $res;
                }catch(PDOException $e){
                    echo $e->getMessage();
                    return false;
                }
    }

    }


    // $user = new User;
    // $allusers = $user->select_all_users();
    // echo '<pre>';
    //     print_r($allusers);
    // echo '</pre>';