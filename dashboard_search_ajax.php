<?php
/**
 * Created by PhpStorm.
 * User: Rashev
 * Date: 3.2.2018 г.
 * Time: 18:25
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

//$_POST["code"]=10100319;

if ($_POST["code"])
{
    $res=$ski->getDataFromNumber($_POST["code"]);
    //TODO да се допише проверка за кода, дали е само цифри и дали принадлежи на тази компания!

    switch  ($res['type']) {
        case 1:
            //$ski->getSkiByID($res['id']);
            $ski_result=$ski->getSkiByID($res['id'], $res['type']);
            $ski_json_str=json_encode($ski_result);
            $ski_json_str=str_replace("null","\"\"", $ski_json_str);  //за да не показваме null на клиента, го заменяме с ""
            echo  $ski_json_str;
            break;
        case 2:

            break;
        case 7:

            $json=$ski->getOrder($res['id']);
            $ietm_json=$json['order_json'];

            $_POST['from_date']=$json['from_date'];
            $_POST['to_date']=$json['to_date'];

            unset($json['order_json']);
            $json_form=json_encode($json);

            break;
        default:
            //$search_message=$lang[66];
//ToDo
            $search_message= "undefinied";
    }

}

?>