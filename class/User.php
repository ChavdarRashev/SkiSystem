<?php
class User
{
    protected $dataBaseObject;
    protected $salt_length;

    function __construct($db, $salt_length_mod = 7)
    {
        $this->dataBaseObject = $db;
        $this->salt_length = $salt_length_mod;
    }

    /*Използва се във версия 3.0*/
    public function isUserExist($userName)
    {
        try {
            $sql = "SELECT username FROM admins WHERE username='$userName'";

            /*** fetch into an PDOStatement object ***/
            $stmt = $this->dataBaseObject->query($sql);

            /*** echo number of columns ***/
            $result = $stmt->fetch(PDO::FETCH_NUM);

            if ($result > 0) return TRUE;
            else  return FALSE;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }

    public function isEmailExist($email)
    {
        try {
            $sql = "SELECT email FROM users WHERE email='$email'";

            /*** fetch into an PDOStatement object ***/
            $stmt = $this->dataBaseObject->query($sql);

            /*** echo number of columns ***/
            $result = $stmt->fetch(PDO::FETCH_NUM);

            if ($result > 0) return FALSE;
            else  return TRUE;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }

    /*Използва се във версия 3.0*/
    public function generateHash($plainText, $salt = null, $salt_length)
    {
        if ($salt === null) {
            $salt = substr(md5(uniqid(rand(), true)), 0, $salt_length);
        } else {
            $salt = substr($salt, 0, $salt_length);
        }

        return $salt . sha1($salt . $plainText);
    }

    /*Използва се във версия 3.0*/
    public function addUser($realname, $username, $password, $permission)
    {

        try {

            //Generate hash
            $password = $this->generateHash($password, NULL, $this->salt_length);

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO admins (realname, username, password, permission, del) 
    VALUES (?, ?, ?, ?, '0')");

            // bind the paramaters
            $stmt->bindParam(1, $realname, PDO::PARAM_STR, 51);
            $stmt->bindParam(2, $username, PDO::PARAM_STR, 30);
            $stmt->bindParam(3, $password, PDO::PARAM_STR, 150);
            $stmt->bindParam(4, $permission, PDO::PARAM_INT);


            // execute the prepared statement
            $stmt->execute();
            $lastInsertId = $this->dataBaseObject->lastInsertId();
            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return $this->dataBaseObject->lastInsertId();

        } catch (PDOException $e) {
            echo $e->getMessage();
        }

    }

    public function addUserTwitter($username, $password, $email, $firstname, $lastname, $twitter_id, $twitter)
    {
        try {

            // prepare
            // prepare the SQL statement

            $stmt = $this->dataBaseObject->prepare("INSERT INTO users (username, password, email, first_name, last_name, twitter, twitter_id,  activated) VALUES (:username, :password, :email, :firstname, :lastname, :twitter, :twitter_id, '0')");

            // bind the paramaters
            $stmt->bindParam(':username', $username, PDO::PARAM_STR, 50);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR, 40);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR, 150);
            $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR, 100);
            $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR, 100);
            $stmt->bindParam(':twitter', $twitter, PDO::PARAM_STR, 150);
            $stmt->bindParam(':twitter_id', $twitter_id, PDO::PARAM_STR, 30);

            $password = $this->generateHash($password);

            // execute the prepared statement
            $stmt->execute();


            return $this->dataBaseObject->lastInsertId();

        } catch (PDOException $e) {
            echo $e->getMessage();
        }

    }

    public function addUserFacebook($username, $password, $email, $firstname, $lastname)
    {
        try {

            // prepare
            // prepare the SQL statement

            $stmt = $this->dataBaseObject->prepare("INSERT INTO users (username, password, email, first_name, last_name, activated) VALUES (:username, :password, :email, :firstname, :lastname, '1')");

            // bind the paramaters
            $stmt->bindParam(':username', $username, PDO::PARAM_STR, 50);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR, 40);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR, 150);
            $stmt->bindParam(':firstname', $firstname, PDO::PARAM_STR, 100);
            $stmt->bindParam(':lastname', $lastname, PDO::PARAM_STR, 100);

            $password = $this->generateHash($password);

            // execute the prepared statement
            $stmt->execute();

            $lastID = $this->dataBaseObject->lastInsertId();


        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        mkdir(SERVER_PATH . "uploads/$username", 0777);
        $stmt = $this->dataBaseObject->prepare("INSERT INTO dirs (dir_name,dir_path, user_id) VALUES (:dir_name, :dir_path, $lastID)");

        // bind the paramaters
        $stmt->bindParam(':dir_name', $dir_name, PDO::PARAM_STR, 80);
        $stmt->bindParam(':dir_path', $dir_path, PDO::PARAM_STR, 400);

        $dir_name = $username;
        $dir_path = SERVER_PATH . 'uploads/' . $dir_name;

        // execute the prepared statement
        try {
            $stmt->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return $this->dataBaseObject->lastInsertId();
    }


    public function user_activated($userID)
    {
        try {

            // prepare
            // prepare the SQL statement

            $stmt = $this->dataBaseObject->prepare("UPDATE users SET activated='1' WHERE id=:userID AND activated='0'");

            // bind the paramaters
            $stmt->bindParam(':userID', $userID, PDO::PARAM_INT);

            // execute the prepared statement
            $stmt->execute();

            $result = $stmt->rowCount();


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }


        $sql = "SELECT username, current_quota, last_week_upload, week_upload_count, UNIX_TIMESTAMP(pay_data) FROM users WHERE id=$userID";

        /*** fetch into an PDOStatement object ***/
        if ($result == 1) {
            $stmt = $this->dataBaseObject->query($sql);
            foreach ($stmt as $row) {
                $username = $row['username'];
                $quota = $row['current_quota'];
                $week_upload = $row['last_week_upload'];
                $upload_count = $row['week_upload_count'];
                $pay_data = $row[5];
            }

            $this->username = $row['username'];
            $this->userId = $userID;
            $this->current_quota = $quota;
            $this->last_week_upload = $week_upload;
            $this->week_upload_count = $upload_count;
            if ((time() - (60 * 60 * 24 * 365)) < $pay_data) {
                $this->pay_data = 'true';
            } else {
                $this->pay_data = 'false';
            }


            mkdir(SERVER_PATH . "uploads/$username", 0777);
            $stmt = $this->dataBaseObject->prepare("INSERT INTO dirs (dir_name,dir_path, user_id) VALUES (:dir_name, :dir_path, $userID)");

            // bind the paramaters
            $stmt->bindParam(':dir_name', $dir_name, PDO::PARAM_STR, 80);
            $stmt->bindParam(':dir_path', $dir_path, PDO::PARAM_STR, 400);

            $dir_name = $username;
            $dir_path = SERVER_PATH . 'uploads/' . $dir_name;

            // execute the prepared statement
            try {
                $stmt->execute();
            } catch (PDOException $e) {
                echo $e->getMessage();
                return FALSE;
            }
            return TRUE;


        }

    }

    /*Използва се във версия 3.0*/
    public function user_fullinfo_by_id($id)
    {
        try {
            $stmt = $this->dataBaseObject->prepare("SELECT realname, username, permission  FROM admins WHERE id=?");

            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);

            // execute the prepared statement
            $stmt->execute();
            //$errors = $sql->errorInfo();
            //var_dump($errors);

            foreach ($stmt as $row) {
                $arr[realname] = $row[0];
                $arr[username] = $row[1];
                $arr[permission] = $row[2];
            }


            return $arr;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

    }

    public function user_get_picture($username)
    {

        $stmt = $this->dataBaseObject->prepare("SELECT picture, picture_size  FROM users WHERE username=:userName");

        // bind the paramaters
        $stmt->bindParam(':userName', $username, PDO::PARAM_STR);

        // execute the prepared statement
        $stmt->execute();

        foreach ($stmt as $row) {

        }


        return $row;


    }

    public function user_author_pic_del($username)
    {

        try {


            $stmt = $this->dataBaseObject->query("UPDATE users SET picture='', picture_size=0  WHERE username='$username'");


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }

        return TRUE;

    }


    public function user_update_social($username, $web, $facebook, $twitter, $youtube, $flickr, $google)
    {

        try {

            // prepare
            // prepare the SQL statement

            $stmt = $this->dataBaseObject->prepare("UPDATE users SET  web=:web, facebook=:facebook, twitter=:twitter, youtube=:youtube, flickr=:flickr, google=:google  WHERE username='$username'");

            // bind the paramaters
            $stmt->bindParam(':web', $web, PDO::PARAM_STR, 150);
            $stmt->bindParam(':facebook', $facebook, PDO::PARAM_STR, 150);
            $stmt->bindParam(':twitter', $twitter, PDO::PARAM_STR, 150);
            $stmt->bindParam(':youtube', $youtube, PDO::PARAM_STR, 150);
            $stmt->bindParam(':flickr', $flickr, PDO::PARAM_STR, 150);
            $stmt->bindParam(':google', $google, PDO::PARAM_STR, 150);


            // execute the prepared statement
            $stmt->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }

        return TRUE;

    }

    public function user_update_basic($id, $username)
    {

        $user_exist = "";
        if (!$this->isUserExist($username)) {
            return ("user_exist");
        }


        try {

            // prepare
            // prepare the SQL statement

            $stmt = $this->dataBaseObject->prepare("UPDATE users SET username=:username  WHERE id='$id'");

            // bind the paramaters
            $stmt->bindParam(':username', $username, PDO::PARAM_STR, 150);

            // execute the prepared statement
            $stmt->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return 'NO';
        }

        return 'YES';

    }

    public function user_update_info($id, $realname1, $permission)
    {

        try {

            // prepare
            // prepare the SQL statement

            $stmt = $this->dataBaseObject->prepare("UPDATE admins SET realname=?, permission=?  WHERE id=?");

            // bind the paramaters
            $stmt->bindParam(1, $realname1, PDO::PARAM_STR, 51);
            $stmt->bindParam(2, $permission, PDO::PARAM_INT);
            $stmt->bindParam(3, $id, PDO::PARAM_INT);

            // execute the prepared statement
            $stmt->execute();


            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname1,$permission, $id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }

        return TRUE;

    }

    public function user_update_picture($username, $picture, $picture_size)
    {

        try {


            $stmt = $this->dataBaseObject->query("UPDATE users SET picture='$picture', picture_size=$picture_size  WHERE username='$username'");


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }

        return TRUE;

    }

    public $userId;
    public $username;
    public $realname;
    public $permission;

    /*Използва се във версия 3.0*/
    public function authentication($f_user, $password)
    {

        try {

            $STH = $this->dataBaseObject->prepare("SELECT `id`, `realname`, `username`, `permission`, `password`  from `admins` WHERE username = ? and del='0'");
            $STH->bindValue(1, $f_user, PDO::PARAM_STR);

            $STH->execute();
            $errors = $STH->errorInfo();
            //var_dump($errors);

            /*** fetch into an PDOStatement object ***/
            foreach ($STH as $row) {
                $salt = $row['password'];
                $id = $row['id'];
                $username = $row['username'];
                $realname = $row['realname'];
                $permission = $row['permission'];
            }


            if ($salt != "") $hash = $this->generateHash($password, $salt, $this->salt_length);
            else return FALSE;


            if ($hash == $salt) {
                $this->userId = $id;
                $this->username = $username;
                $this->realname = $realname;
                $this->permission = $permission;

                return TRUE;
            } else return FALSE;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }

    public function authentication_keep_loged($email)
    {
        try {


            $sql = "SELECT id, username, password, current_quota, last_week_upload, week_upload_count, UNIX_TIMESTAMP(pay_data) FROM users WHERE email='$email' and activated='1'";


            /*** fetch into an PDOStatement object ***/


            $stmt = $this->dataBaseObject->query($sql);
            foreach ($stmt as $row) {
                $salt = $row['password'];
                $id = $row['id'];
                $username = $row['username'];
                $quota = $row['current_quota'];
                $week_upload = $row['last_week_upload'];
                $upload_count = $row['week_upload_count'];
                $pay_data = $row[5];
            }


            $this->userId = $id;
            $this->username = $username;
            $this->current_quota = $quota;
            $this->last_week_upload = $week_upload;
            $this->week_upload_count = $upload_count;
            if ((time() - (60 * 60 * 24 * 365)) < $pay_data) {
                $this->pay_data = 'true';
            } else {
                $this->pay_data = 'false';
            }

            return TRUE;


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }


    public function authentication_facebook($email)
    {
        try {

            $sql = "SELECT id, username, current_quota, last_week_upload, week_upload_count, UNIX_TIMESTAMP(pay_data) FROM users WHERE email='$email' and activated='1'";

            /*** fetch into an PDOStatement object ***/


            $stmt = $this->dataBaseObject->query($sql);
            foreach ($stmt as $row) {
                $id = $row['id'];
                $username = $row['username'];
                $quota = $row['current_quota'];
                $week_upload = $row['last_week_upload'];
                $upload_count = $row['week_upload_count'];
                $pay_data = $row[5];
            }


            if ($username) {


                $this->userId = $id;
                $this->username = $username;
                $this->current_quota = $quota;
                $this->last_week_upload = $week_upload;
                $this->week_upload_count = $upload_count;
                if ((time() - (60 * 60 * 24 * 365)) < $pay_data) {
                    $this->pay_data = 'true';
                } else {
                    $this->pay_data = 'false';
                }
                return TRUE;
            } else return FALSE;


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }

    public function authentication_twitter($twitter_id)
    {
        try {

            $sql = "SELECT id, username, current_quota, last_week_upload, week_upload_count, UNIX_TIMESTAMP(pay_data) FROM users WHERE twitter_id='$twitter_id' and activated='1'";

            /*** fetch into an PDOStatement object ***/


            $stmt = $this->dataBaseObject->query($sql);
            foreach ($stmt as $row) {
                $id = $row['id'];
                $username = $row['username'];
                $quota = $row['current_quota'];
                $week_upload = $row['last_week_upload'];
                $upload_count = $row['week_upload_count'];
                $pay_data = $row[5];
            }


            if ($username) {


                $this->userId = $id;
                $this->username = $username;
                $this->current_quota = $quota;
                $this->last_week_upload = $week_upload;
                $this->week_upload_count = $upload_count;
                if ((time() - (60 * 60 * 24 * 365)) < $pay_data) {
                    $this->pay_data = 'true';
                } else {
                    $this->pay_data = 'false';
                }
                return TRUE;
            } else return FALSE;


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }

    public function add_twitter($twitter, $twitter_id)
    {

        try {

            // prepare
            // prepare the SQL statement


            $stmt = $this->dataBaseObject->prepare("UPDATE users SET twitter=:twitter, twitter_id=:twitter_id  WHERE id='$this->userId'");

            // bind the paramaters

            $stmt->bindParam(':twitter', $twitter, PDO::PARAM_STR, 150);
            $stmt->bindParam(':twitter_id', $twitter_id, PDO::PARAM_STR, 30);


            // execute the prepared statement
            $stmt->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }

        return TRUE;
    }

    public function pass_forgot($email)
    {
        $newtoken = md5(uniqid(rand(), true));

        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE users SET pass_forgot='$newtoken' WHERE email=:email");

            // bind the paramaters
            $stmt->bindParam(':email', $email, PDO::PARAM_STR, 150);

            // execute the prepared statement
            $stmt->execute();

            $result = $stmt->rowCount();

            return ($newtoken);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }


    public function passChangeActivated($cod)
    {
        $new_pass = uniqid(rand(), true);
        $new_pass = substr($new_pass, 0, 9);
        $password = $this->generateHash($new_pass);
        try {

            $stmt = $this->dataBaseObject->prepare("SELECT email FROM users WHERE pass_forgot=:cod");
            //*** fetch into an PDOStatement object ***/
            // bind the paramaters
            $stmt->bindParam(':cod', $cod, PDO::PARAM_STR, 32);

            // execute the prepared statement
            $stmt->execute();
            foreach ($stmt as $row) {
                $email = $row['email'];
            }

            // prepare
            // prepare the SQL statement
            if ($email) {
                $stmt = $this->dataBaseObject->prepare("UPDATE users SET pass_forgot='', password='$password' WHERE pass_forgot=:cod");

                // bind the paramaters
                $stmt->bindParam(':cod', $cod, PDO::PARAM_STR, 32);

                // execute the prepared statement
                $stmt->execute();

                $result = $stmt->rowCount();

                if ($result == 1) {

                    $return_arr[0] = $new_pass;
                    $return_arr[1] = $email;
                    return ($return_arr);
                } else {
                    return FALSE;
                }
            } else {
                return FALSE;
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }

    }


    public function isPassCorect($pass, $id)
    {
        try {


            $sql = "SELECT password FROM users WHERE id='$id'";


            /*** fetch into an PDOStatement object ***/


            $stmt = $this->dataBaseObject->query($sql);


            foreach ($stmt as $row) {
                $salt = $row['password'];
            }


            if ($salt != "") $hash = $this->generateHash($pass, $salt);
            else return FALSE;

            if ($hash == $salt) {
                return TRUE;
            } else {
                return FALSE;
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }

    /*Използва се във версия 3.0*/
    public function newPass($id, $new_pass)
    {
        //Generate hash
        $password = $this->generateHash($new_pass, NULL, $this->salt_length);
        try {

            // prepare
            // prepare the SQL statement

            $stmt = $this->dataBaseObject->prepare("UPDATE admins SET password=?  WHERE id=?");

            // bind the paramaters
            $stmt->bindParam(1, $password, PDO::PARAM_STR, 50);
            $stmt->bindParam(2, $id, PDO::PARAM_INT);


            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($password, $id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
             */

            // execute the prepared statement
            $stmt->execute();
            //$errors = $stmt->errorInfo();
            // var_dump($errors);
            return TRUE;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }


    }

    public function isEmailValid($email)
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        } else {
            return false;
        }
    }

    private function isEmailBulletinRegster($email)
    {
        $sql = "SELECT id FROM emailBulletin WHERE email=:email";
        /*** fetch into an PDOStatement object ***/
        $stmt = $this->dataBaseObject->prepare($sql);
        // bind the paramaters
        $stmt->bindParam(':email', $email, PDO::PARAM_STR, 100);
        // execute the prepared statement
        $stmt->execute();


        $row = $stmt->fetch();
        if ($row) return false;
        else return true;
    }

    public function addNewBulletinEmail($email)
    {
        if (!$this->isEmailBulletinRegster($email)) return;
        else {

            try {
                // prepare
                // prepare the SQL statement
                $now = date('Y-m-d H:i:s');
                $ip = $_SERVER['REMOTE_ADDR'];
                $stmt = $this->dataBaseObject->prepare("INSERT INTO emailBulletin (email, createDate, createIP) VALUES (:email, \"$now\", \"$ip\")");

                // bind the paramaters
                $stmt->bindParam(':email', $email, PDO::PARAM_STR, 100);

                // execute the prepared statement
                $stmt->execute();

                //$errors = $stmt->errorInfo();
                //var_dump($errors);

            } catch (PDOException $e) {
                echo $e->getMessage();
            }

            // базата дании
            /*
                --
                -- Структура на таблица `emailBulletin`
                --

                CREATE TABLE IF NOT EXISTS `emailBulletin` (
                  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
                  `email` varchar(100) NOT NULL COMMENT 'email',
                  `createDate` datetime NOT NULL COMMENT 'Дата на вписване',
                  `createIP` varchar(39) NOT NULL COMMENT 'IP от което е извършено вписването',
                  `deleteDate` datetime DEFAULT NULL COMMENT 'Дата на отписване',
                  `deleteIP` int(39) DEFAULT NULL COMMENT 'IP от което е извършено отписването',
                  PRIMARY KEY (`id`)
                ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='email Бюлетин' AUTO_INCREMENT=1 ;
            */
        }

    }


    /*Използва се във версия 3.0*/
    public function getAllUsers()
    {

        $stmt = $this->dataBaseObject->prepare("SELECT id, realname, username, permission  FROM `admins` WHERE del='0'");


        // execute the prepared statement
        $stmt->execute();

        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr[id][$i] = $row[0];
            $arr[realname][$i] = $row[1];
            $arr[username][$i] = $row[2];
            $arr[permission][$i] = $row[3];
            $i++;
        }


        return $arr;


    }

    /*Използва се във версия 3.0*/
    public function getAllResources()
    {

        $stmt = $this->dataBaseObject->prepare("SELECT `id`, `name`, `name_en`, `name_de`, `inheriting`, `link`  FROM `admins_resources`;");
        // execute the prepared statement
        $stmt->execute();

        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $arr['name_en'][$i] = $row[2];
            $arr['name_de'][$i] = $row[3];
            $arr['inheriting'][$i] = $row[4];
            $arr['link'][$i] = $row[5];
            $i++;
        }

        return $arr;
    }

    /*Използва се във версия 3.0*/
    public function deleteUser($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE admins SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }

    /*Използва се във версия 3.0*/
    public function statistic($start_date, $end_date, $user)
    {

        $data[countPage] = $this->countPages($start_date, $end_date, $user);
        $data[workingTime] = $this->getWorkingTime($start_date, $end_date, $user);
        $data[operations] = $this->countOperation($start_date, $end_date, $user);
        return $data;
    }

    /*Използва се във версия 3.0*/
    private function countPages($start_date, $end_date, $user)
    {
        try {
            $stmt = $this->dataBaseObject->prepare("SELECT count(*) FROM `history_log` WHERE time>? AND time<? AND user_name=?");
            $stmt->bindParam(1, $start_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(2, $end_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(3, $user, PDO::PARAM_STR, 30);

            $stmt->execute();

            foreach ($stmt as $row) {
                $result = $row[0];
            }
            //var_dump($result);
            return $result;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }

    }

    /*Използва се във версия 3.0*/
    private function getWorkingTime($start_date, $end_date, $user)
    {
        $sessArr = $this->getAllSessionsID($start_date, $end_date, $user);
        $c = count($sessArr);

        $total_time = 0;
        for ($i = 0; $i < $c; $i++) {
            $interval = 0;
            $stmt = $this->dataBaseObject->prepare("SELECT  min(time) FROM `history_log` WHERE time>? AND time<? AND session_id=?");
            $stmt->bindParam(1, $start_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(2, $end_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(3, $sessArr[$i], PDO::PARAM_STR);

            $stmt->execute();
            //echo ($sessArr[$i]."<br />");
            //echo ("SELECT  min(time) FROM `history_log` WHERE time>$start_date AND time<$end_date AND session_id=$sessArr[$i]");

            foreach ($stmt as $row) {
                $begin_time = $row[0];
            }
            //var_dump($result);

            $stmt = $this->dataBaseObject->prepare("SELECT  max(time) FROM `history_log` WHERE time>? AND time<? AND session_id=?");
            $stmt->bindParam(1, $start_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(2, $end_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(3, $sessArr[$i], PDO::PARAM_STR);

            $stmt->execute();
            //echo ("<br/>SELECT  max(time) FROM `history_log` WHERE time>$start_date AND time<$end_date AND session_id=$sessArr[$i]");

            foreach ($stmt as $row) {
                $end_time = $row[0];
            }
            //var_dump($result);
            $start = new DateTime($begin_time);
            $end = new DateTime($end_time);
            //echo($begin_time."<br />".$end_time);
            $interval = $start->diff($end);

            $temp_minute = $interval->format('%i');
            $temp_hour = $interval->format('%h');

            $total_time = $total_time + $temp_minute + ($temp_hour * 60);
        }

        $hour = (int)($total_time / 60);
        $minute = ($total_time % 60);
        $t = "$hour часа и $minute минути";
        return $t;
    }

    /*Използва се във версия 3.0*/
    private function countOperation($start_date, $end_date, $user)
    {
        try {
            $stmt = $this->dataBaseObject->prepare("SELECT count(*) FROM `history_sql` WHERE time>? AND time<? AND user=?");
            $stmt->bindParam(1, $start_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(2, $end_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(3, $user, PDO::PARAM_STR, 30);

            $stmt->execute();

            foreach ($stmt as $row) {
                $result = $row[0];
            }
            //var_dump($result);
            //if ($result=="") $result=0;


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return $result;
    }


    /*Използва се във версия 3.0*/
    private function getAllSessionsID($start_date, $end_date, $user)
    {
        try {
            $stmt = $this->dataBaseObject->prepare("SELECT  Distinct(session_id) FROM `history_log` WHERE time>? AND time<? AND user_name=?");
            $stmt->bindParam(1, $start_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(2, $end_date, PDO::PARAM_STR, 19);
            $stmt->bindParam(3, $user, PDO::PARAM_STR, 30);

            $stmt->execute();

            $i = 0;
            foreach ($stmt as $row) {
                $result[$i] = $row[0];
                $i++;
            }
            //var_dump($result);
            return $result;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
    }

    /*Използва се във версия 4.0 нужна за SkiSystem*/
    //Връща първата възможна старница до която има достъп потребител с подадените права.
    public function getFirstAllowPage($permission)
    {
     $resources=$this->getAllResources();
        for($i=0;$i<count($resources['id']);$i++)
        {


            $exponent=$resources['id'][$i]-1;
            $temp=pow(2,$exponent);
            $z=$temp&$permission;
            if ($z!=0)
            {
                return ($resources['link'][$i]);
                break;
            };


        }
     }
}	

class SkiUser extends User
{
	
	public $company;
	public $language;
    public $currency;

	//main user authentication
	public function authentication ($f_user, $password)
	{
		
		try {        
			    
			    $STH = $this->dataBaseObject->prepare("SELECT `id`, `realname`, `username`, `permission`, `password`, `company`, `language`  from `admins` WHERE username = ? and del='0'");
			    $STH->bindValue(1, $f_user, PDO::PARAM_STR);
   
          $STH->execute();
          $errors = $STH->errorInfo();
          
	        
			  
			    /*** fetch into an PDOStatement object ***/
			    foreach ($STH as $row)
				        {
				        $salt=$row['password'];
				        $id=$row['id'];
				        $username=$row['username'];
				        $realname=$row['realname'];
				        $permission=$row['permission'];
				        $company=$row['company'];
				        $language=$row['language'];
				        $arr=$this->getCompanyInfo($company);
				        $currency=$arr['currency'];
				        }

			   
				   if ($salt!="") $hash=$this->generateHash($password,$salt,$this->salt_length);
				   else return FALSE;			
				   	
				   	
				   	   
				   if ($hash==$salt)
				    { 
				    	$this->userId=$id;
				    	$this->username=$username;
				    	$this->realname=$realname;
	                    $this->permission=$permission;
	                    $this->company=$company;
                        $this->language=$language;
                        $this->currency=$currency;
				    	return TRUE;				      
				    }	
				   else return FALSE;  
			    }
			catch(PDOException $e)
			    {
			    echo $e->getMessage();
			    return FALSE;
			    }
	}

     //Update user language
     public function admin_update_language ($id, $language)
{


    try {

        // prepare
        // prepare the SQL statement

        $stmt = $this->dataBaseObject->prepare("UPDATE admins SET language=:language  WHERE id='$id'");

        // bind the paramaters
        $stmt->bindParam(':language', $language, PDO::PARAM_STR, 2);

        // execute the prepared statement
        $stmt->execute();

    }

    catch(PDOException $e)
    {
        echo $e->getMessage();
        return '0';
    }

    return '1';

}

    // Check if user already exist for this company
    public function isUserExist ($userName, $company = null)
    {
        try {
            $sql = "SELECT username FROM admins WHERE username='$userName' AND company=$company";

            /*** fetch into an PDOStatement object ***/
            $stmt = $this->dataBaseObject->query($sql);

            /*** echo number of columns ***/
            $result = $stmt->fetch(PDO::FETCH_NUM);

            if ($result>0) return TRUE;
            else  return FALSE;
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
            return FALSE;
        }
    }


    // Add new user for this company
    public function addUser ($realname, $username, $password, $permission, $company = null)
    {

        try {

            //Generate hash
            $password=$this->generateHash($password,NULL, $this->salt_length);

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO admins (realname, username, password, permission, company, del) 
    VALUES (?, ?, ?, ?, ?, '0')");

            // bind the paramaters
            $stmt->bindParam(1, $realname, PDO::PARAM_STR, 51);
            $stmt->bindParam(2, $username, PDO::PARAM_STR, 30);
            $stmt->bindParam(3, $password, PDO::PARAM_STR, 150);
            $stmt->bindParam(4, $permission, PDO::PARAM_INT);
            $stmt->bindParam(5, $company, PDO::PARAM_INT);



            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();
            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return $this->dataBaseObject->lastInsertId();

        }

        catch(PDOException $e)
        {
            echo $e->getMessage();
        }

    }

    //Get full info about company
    public function getCompanyInfo ($company)
    {
        $STH = $this->dataBaseObject->prepare("SELECT  `name`, `name_of_rent_business`, `resort`, `address`, `phone`, `currency`  from `companies` WHERE id = ?");
        $STH->bindValue(1, $company, PDO::PARAM_INT);

        $STH->execute();
        $errors = $STH->errorInfo();



        /*** fetch into an PDOStatement object ***/
        foreach ($STH as $row)
        {
            $arr['name']=$row['name'];
            $arr['name_of_rent_business']=$row['name_of_rent_business'];
            $arr['resort']=$row['resort'];
            $arr['address']=$row['address'];
            $arr['phone']=$row['phone'];
            $arr['currency']=$row['currency'];

        }

        return $arr;
    }
} 
?>