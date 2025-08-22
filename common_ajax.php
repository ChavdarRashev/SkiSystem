<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 12/19/2017
 * Time: 4:58 PM
 */

if (!$_GET[term])
{
    // if session check fails, invoke error handler
    header("Location: index.php");
    exit();
};


$term=$_GET[term];
$code=$_GET[db];

/*Да се махне*/
require_once "set/incfp_1.php";
/*Край да се махне*/

require_once "set/incfp.php"; //All pages variable
require_once "set/db.php";   //DB connect  only for main DB
require_once "class/Ski.php";



/*Да се махне*/
// Private DB connect
try {
    # MySQL with PDO_MYSQL
    $DBH1 = new PDO("mysql:host=$db_host_private;dbname=$db_name_private", $db_user_private, $db_pass_private);
    $DBH1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
    $DBH1->exec("set names utf8");
} catch (PDOException $e) {
    echo $e->getMessage();
}
// End of private DB  connect

/*Край да се махне*/


/*
$permission=$_SESSION['permission'];
$k=2&$permission;

if ($k==0)
{
    // if don't permission, invoke error handler
    header("Location: logout.php");
    exit();
};

*/

//Companies object
$ski = new  Ski($DBH1);
//Get short detail list of all companie
$arr=$ski->getDomainsData($term, $code);

$len=count($arr[name]);
for ($i=0;$i<$len;$i++)
{
    $com="";
    $sub_html="";


    $html.="{ \n";
    $html.="\"id\":\"".$arr[id][$i]."\",\n";

    $html.="\"value\":\"".$arr[name][$i]."\",\n";

    $html.="\"label\":\"".$arr[name][$i]."\"\n";

    if ($i+1==$len) $html.="}\n";
    else $html.="},\n";
}


$html="[".$html."]";

echo ($html)


?>
