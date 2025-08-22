<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 11/29/2017
 * Time: 3:19 PM
 */

require_once "set/incfp.php"; //All pages variable
require_once "set/db.php";   //DB connect  only for main DB

require_once ('class/User.php');
$user = new SkiUser($DBH, SALT_LENGTH);

$user_id=$_SESSION['id'];

if ($user_id and $_POST["language"])
{

    if ($user->admin_update_language($user_id,$_POST["language"]))
    {
        $_SESSION['language']=$_POST["language"];
        setcookie('language', "$_POST[language]", time() + (86400 * 180), "/"); // 86400 = 1 day
        echo '1';

        exit();
    }
    else {
        echo('0');
        exit();
    }

}
echo('0');
?>