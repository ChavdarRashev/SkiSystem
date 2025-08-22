<?php

$session_expired_time=1800; // Session timeout in seconds


$db_user='skisys';
$db_pass='Smolyan1976!!!';
$db_host="localhost";
$db_name="skisystem";

$charset="utf8";				 // This is charset for properly connection betwen client and MySQL data base. This set is necessary MySQL server version 4.1 and maybe above



//Time now
$date_now=date("Y-m-d G:i:s");
$date_now_day=date("Y-m-d");
$date_1=date("Y-m-d", time()+86400);

$date_2=date("Y-m-d", time()-86400);
$date_3=date("Y-m-d", time()-172800);
$date_4=date("Y-m-d", time()-259200);
$date_5=date("Y-m-d", time()-345600);


//site settings
$set_site_name="Audit Process Management Platform";
define('SALT_LENGTH', 7);
define('HISTORY_LENGTH', 9);
define('EUR', 1.95583);
define('DDS', 0.2);
define('PASS_LENGHT', 3);



define('URL', "skisys.com/");



?>