<?php

require_once "set/incfp.php"; //All pages variable
require_once "set/db.php";   //DB connect

require_once ('class/User.php');
$user = new User($DBH, SALT_LENGTH);

$user->newPass(1,'qazwsx');

?>

