<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 2/8/2018
 * Time: 12:43 PM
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

$person_last_name=$_POST['person_last_name'] ?? null;
$company=$_POST['company'] ?? null;
$upadet_id=$_POST['upadet_id'] ?? null;


// Save new order request from AJAX
if (($person_last_name OR $company) AND $upadet_id=="")
{

    $order=$ski->saveNewOrder();

    //var_dump($_POST);

    $orderObject =  json_decode($_POST['arrays']);
    //var_dump($_POST['arrays']);

    //var_dump($orderObject->items_array[0]->dataset->number);

    // For single items
    foreach ($orderObject->items_array as $key => $value) {
        //var_dump($value->dataset->number);
        $item_arr=$ski->getDataFromNumber($value->dataset->number);
        $ski->saveOrderItem($order,NULL,$item_arr['type'], $item_arr['id'],$_POST['from_date'],$_POST['to_date']);
    }

    //For items in packets
    $i=1;
    foreach ($orderObject->packages_array as $key => $value) {
        //var_dump($value->items);
        foreach ($value->items as $key1 => $value1) {
            // var_dump($value1);
            $item_arr = $ski->getDataFromNumber($value1->dataset->number);
            $ski->saveOrderItem($order, $i, $item_arr['type'], $item_arr['id'], $_POST['from_date'], $_POST['to_date']);
        }
        $i++;
    }

    $order_number= $ski->buildItemNumber("7", $order, $_SESSION['company']);
    echo ($order_number);
    exit();

}
// End of save new order

?>