<?php
/**
 * Created by PhpStorm.
 * User: Rashev
 * Date: 2.2.2018 г.
 * Time: 20:13
 */


require_once "include.php"; //All pages variable

$permission=$_SESSION['permission'];

// permission check
$k=1&$permission;

if ($k==0)
{
    // if don't permission, invoke error handler
    echo(false);
    exit();
};


require_once ('class/Ski.php');
$ski = new  Ski($DBH);


if ($_POST["goods_type"] AND $_POST["id"])
{

   $ski-> skiUpdateDepot ($_POST["goods_type"], $_POST["id"], $_POST["select"]);

}

?>