<?php
echo (session_id());
// logout.php - destroys session and returns to login form

if(session_id() == '') {  // session isn't started    
    session_start();

    if ($_SESSION['id']) {
        //Simple log system
        require_once "class/history_log_class.php";

        require_once "set/incfp_" . $_SESSION['company'] . ".php";   //DB connect  for specific user


        //DB connect
        try {
            # MySQL with PDO_MYSQL
            $DBH1 = new PDO("mysql:host=$db_host_private;dbname=$db_name_private", $db_user_private, $db_pass_private);
            $DBH1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
            $DBH1->exec("set names utf8");
            $DBH1->exec("set time_zone = '" . TIMEZONE . "'");
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        //End of DB connect

        $simpleLog = new SQL_log_history($DBH1);
        $url_array = parse_url($_SERVER['REQUEST_URI']);

        $nameOfScript = ($url_array[query]) ? basename($_SERVER['PHP_SELF']) . "?" . $url_array[query] : basename($_SERVER['PHP_SELF']);
        if ($_POST[id] != "") $nameOfScript = basename($_SERVER['PHP_SELF']) . " post id=" . $_POST[id];  // по този начин ако има post параметър id го записваме за да имаме представа за кой обект става въпрос

        $liID = $simpleLog->simpleLog($_SESSION['session_id'], $_SESSION['id'], $nameOfScript);
        $simpleLog->logDescription($liID, $_SESSION['id'], 2, $parameters); //1 - sysytem LogOut
        //End of simple log system
    }
}


// destroy all session variables
session_regenerate_id(true);    // change session ID for the current session and invalidate old session ID
session_start();
session_unset();
session_destroy();
setcookie("PHPSESSID", "", 1); // http://stackoverflow.com/questions/8641929/session-destroy-not-unsetting-the-session-id
// no session_destroy function, because destroy log session variable.

// redirect browser back to login page
header("Location: index.php");

?>