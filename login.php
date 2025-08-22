<?php
require_once "set/incfp.php"; //All pages variable
require_once "set/db.php";   //DB connect  only for main DB



// authenticate using form variables
$f_user=$_POST['f_user'];
$f_pass=$_POST['password'];


require_once ('class/User.php');

$user = new SkiUser($DBH, SALT_LENGTH);
	 
// check login and password


if ($user->authentication($f_user, $f_pass))
	    { 	    	
			 	// initiate a session
	      session_start();
	      session_regenerate_id(true); // http://stackoverflow.com/questions/8641929/session-destroy-not-unsetting-the-session-id
	      $_SESSION['id']=$user->userId;
	      $_SESSION['realname']=$user->realname;
	      $_SESSION['username']=$user->username;	
	      $_SESSION['permission']=$user->permission;
	      $_SESSION['session_id']=session_id(); //Уникалната сесийна променлива
            $_SESSION['CREATED'] = time(); //http://stackoverflow.com/questions/520237/how-do-i-expire-a-php-session-after-30-minutes
	    	$_SESSION['company']=$user->company;
            $_SESSION['language']=$user->language;
            $_SESSION['currency']=$user->currency;



            setcookie('language', "$user->language", time() + (86400 * 180), "/"); // 86400 = 1 day


            //Simple log system
            require_once "class/history_log_class.php";

            require_once "set/incfp_".$_SESSION['company'].".php";   //DB connect  for specific user


            //DB connect
            try {
                # MySQL with PDO_MYSQL
                $DBH1 = new PDO("mysql:host=$db_host_private;dbname=$db_name_private", $db_user_private, $db_pass_private);
                $DBH1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
                $DBH1 -> exec("set names utf8");
                $DBH1 -> exec("set time_zone = '".TIMEZONE."'");
            }
            catch(PDOException $e)
            {
                echo $e->getMessage();
            }
            //End of DB connect

            $simpleLog= new SQL_log_history($DBH1);
            $url_array=parse_url($_SERVER['REQUEST_URI']);
            $query = $url_array['query'] ?? null;
            $id = $_POST['id'] ?? '';

            $nameOfScript = $query ? basename($_SERVER['PHP_SELF'])."?".$query : basename($_SERVER['PHP_SELF']);
            if ($id!="") $nameOfScript=basename($_SERVER['PHP_SELF']) . " post id=".$id;  // по този начин ако има post параметър id го записваме за да имаме представа за кой обект става въпрос

            $liID=$simpleLog -> simpleLog ($_SESSION['session_id'] ,$_SESSION['id'], $nameOfScript);
            $simpleLog -> logDescription ($liID,$_SESSION['id'], 1, ''); //1 - sysytem LogIn
            //End of simple log system

            // dashboard.php - is page for evryone, ho have any permisson in system. This page have no content only menu
            $redirect_url=$user->getFirstAllowPage($user->permission);

            echo("
								<html>
									<head>
									<meta http-equiv=\"refresh\" content=\"0;URL=$redirect_url\">
    							</head>
    							</html>
   					");
   					exit();	    	
	    }	
	    else 
	    {

	    	echo("
						<html>
						<head>
						<meta http-equiv=\"refresh\" content=\"0;URL=index.php?e=err\">
					  </head>
					  </html>
					    ");
					   exit();
	    }
	
	
?>