<?php
require_once "set/incfp.php"; //All pages variable


if(session_id() == '') {  // session isn't started    
    session_start();
}


//На дадено време сесията изтича.
//http://stackoverflow.com/questions/520237/how-do-i-expire-a-php-session-after-30-minutes
if (time() - $_SESSION['CREATED'] > $session_expired_time) {
    // session started more than 10 minutes ago
    session_regenerate_id(true);    // change session ID for the current session and invalidate old session ID
		session_unset();
    session_destroy();
    setcookie("PHPSESSID", "", 1); // http://stackoverflow.com/questions/8641929/session-destroy-not-unsetting-the-session-id
}
else
{
	$_SESSION['CREATED']=time();  // Още десет минути.
}





if ($_SESSION['id'])
{
    $language = $_SESSION['language'];
	require_once "class/history_log_class.php";
	require_once "set/incfp_".$_SESSION['company'].".php";   //DB connect  for specific user
  
  
  //DB connect
					try { 
							  # MySQL with PDO_MYSQL
							  $DBH = new PDO("mysql:host=$db_host_private;dbname=$db_name_private", $db_user_private, $db_pass_private);
                              $DBH->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
							  $DBH -> exec("set names utf8");
							 }
							catch(PDOException $e) 
							{
							echo $e->getMessage();
							}										
  //End of DB connect
	
	
	//Simple log system
	$simpleLog= new SQL_log_history($DBH);
	$url_array=parse_url($_SERVER['REQUEST_URI']);

    $url_query= $url_array['query'] ?? '';
    $id=$_POST['id'] ?? null;
	
	$nameOfScript = ($url_query) ? basename($_SERVER['PHP_SELF'])."?".$url_query : basename($_SERVER['PHP_SELF']);
	if (!$id) $nameOfScript=basename($_SERVER['PHP_SELF']) . " post id=".$id;  // по този начин ако има post параметър id го записваме за да имаме представа за кой обект става въпрос
    $liID=$simpleLog -> simpleLog ($_SESSION['session_id'] ,$_SESSION['id'], $nameOfScript);
	//End of simple log system	
}

require_once "class/common_class.php";
require_once "class/Ski.php";
require_once "class/class_file.php";
require_once "class/class_fileDB.php";
require_once "class/class_fileDB_extend.php";

$charset = "UTF-8";
$mime = "text/html";

switch ($language) {
    case 'bg':
        $lang['datatables']="\"lengthMenu\": \"Покажи _MENU_ реда на страница\",
        \"zeroRecords\": \"Няма намерени резултати\",
        \"info\": \"Покажи страница _PAGE_ от _PAGES_\",
        \"infoEmpty\": \"Няма записи\",
        \"infoFiltered\": \"(Филтрирано от общо _MAX_  записа)\",
        \"search\":         \"Търси:\",
        \"paginate\": {
        \"first\":      \"Първа\",
        \"last\":       \"Последна\",
        \"next\":       \"Следваща\",
        \"previous\":   \"Предишна\"
    }";

        break;
    case 'de':


        break;
    default:
       $lang['datatables']="\"lengthMenu\": \"Display _MENU_ records per page\",
        \"zeroRecords\": \"Nothing found - sorry\",
        \"info\": \"Showing page _PAGE_ of _PAGES_\",
        \"infoEmpty\": \"No records available\",
        \"infoFiltered\": \"(filtered from _MAX_ total records)\"";

}



?>