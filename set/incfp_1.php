<?php

$db_user_private='skisys';
$db_pass_private='Smolyan1976!!!';
$db_host_private="localhost";
$db_name_private="skisystem_private1";



//Set time zone for system
//define('TIMEZONE', 'Europe/Paris');
define('TIMEZONE', 'Europe/Sofia');
date_default_timezone_set(TIMEZONE);

define('FileSize', 1048576);  // The maximum file size in bytes 1048576 - 1MB
define ('FileTypes', array('jpg', 'jpeg'));  // Аllowed file types for upload
define('PicFilePath', '../ski_images1/');  //  Path to the filesystem where picture files save

define('SPINNER_TIME', 400);

?>