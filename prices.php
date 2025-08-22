<?php
/**
 * Created by PhpStorm.
 * User: Rashev
 * Date: 29.12.2017 г.
 * Time: 10:33
 */


require_once"include.php";


$permission=$_SESSION['permission'];
$language=$_SESSION['language'];

// permission check
$k=256&$permission;

if ($k==0)
{
    // if don't permission, invoke error handler
    header("Location: logout.php");
    exit();
};

//end of permission check

//page lang settings

switch ($language) {
    case 'bg':
        $lang[0]="Ski rental software" ;
        $lang[1]="Пакети" ;
        $lang[2]="Ски" ;
        $lang[3]="Сноуборд" ;
        $lang[4]="Обувки" ;
        $lang[5]="Щеки" ;
        $lang[6]="Каски" ;
        $lang[7]="Други" ;
        $lang[8]="Цени ски гардероб" ;
        $lang[9]="Име на цената*";
        $lang[10]="Цена ".$_SESSION['currency']."*";
        $lang[11]="Описание";
        $lang[12]="В базата данни вече има цена за този тип артикул с това име.Нов запис не е направен.";
        $lang[13]="Запис";
        $lang[14]="Обнови";
        $lang[15]="Нова цена";
        $lang[16]="Скрий цената. Скрита цена не се визуализира и не може да бъде добавяна към продукт. Всички продукти до момента с тази цена остават с цената.";
        $lang[17]="Редактирай цената";
        $lang[18]="Да се премахне ли от ситемата цена с име:";
        $lang[19]="Внимание!";
        $lang[20]="Скриване";
        $lang[21]="Отказ";

        break;
    case 'de':
        $lang[0]="Ski rental software" ;


        break;
    default:
        $lang[0]="Ski rental software" ;
        $lang[1]="Packages";

}

//end of page lang settings

$error_message = "";
$error_message_update="";

$ski = new  Ski($DBH);
$goods_type=$_POST['goods_type'] ?? null;
$name=$_POST['name'] ?? null;
$price=$_POST['price'] ?? null;
$update_goods=$_POST['update_goods'] ?? null;
//Add new price
if ($goods_type>0 AND $name!="" AND $price!="")
{
    // check if have name before with this name in DB
    if ($ski->checkDoubleNewPriceName($_POST['name'], $_POST['goods_type']))
    {
       $error_message=$lang[12];
    }
    else {
        $last_id=$ski->addNewPrice($_POST['name'], $_POST['goods_type'], $_POST['price'], $_POST['description']);
        $parameters="Name of price - ".$_POST['name'].", price -".$_POST['price'];
        $simpleLog->logDescription($liID, $_SESSION['id'], 7, $parameters, $last_id); //7- Add new price
    }
}

//Update price
if ($update_goods>0 AND $_POST['name']!="" AND $_POST['price']!="")
{
    // check if have name before with this name in DB
    if ($ski->checkDoubleNewPriceName($_POST['name'], $_POST['update_goods_type'], $_POST['update_goods']))
    {
        $error_message_update=$lang[12];
    }
    else {
        $ski->updatePrice($_POST['update_goods'], $_POST['name'], $_POST['price'], $_POST['description']);
        $parameters="Name of price - ".$_POST['name'].", price -".$_POST['price'];
        $simpleLog->logDescription($liID, $_SESSION['id'], 8, $parameters, $_POST['update_goods']); //8- Update a price
    }
}

//Delete price
$ident=$_GET['ident'] ?? null;
if($ident>0)
{
    if ($ski->deletePrice($_GET['ident']))
    {

        $price_info=$ski->priceFullInfoById($_GET['ident']);
        $parameters = $_SESSION['username']." (".$_SESSION['realname'].")";
        $parameters="Name of price - ".$price_info['name'].", price -".$price_info['price'];
        $simpleLog->logDescription($liID, $_SESSION['id'], 9, $parameters, $_GET['ident']); //9- Delete price
    }
}


# finally, output the mime type and prolog type
header("Content-Type: $mime;charset=$charset");
header("Vary: Accept");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?=$lang[0]?></title>

    <?php require_once"meta_include.php" ?>
    <?php require_once"scripts.php" ?>

    <script>
        $( function() {
            $( "#tabs" ).tabs();
        } );
    </script>

    <script>

        $( function() {
            $( document ).tooltip({
                classes: {
                    "ui-tooltip": "suggestion"
                }
            });
        } );

        $(document).ready(function () {
            var flag = true;
            $(".row-price-sub2").click(function(){
                $(this).parent().next().slideToggle();
                $(this).parent().toggleClass( "edit-price" )
            });
        })



    </script>

    <script>

        $(document).ready(function () {
                $( ".del" ).click( function( event ) {
                    console.log("kaval");
                    event.preventDefault();
                    var targetUrl = $(this).attr("href");
                    var name = $(this).attr("data");

                    $('#message').text(name)


                    $( "#dialog-confirm" ).dialog({
                        minWidth: 600,
                        minHeight: 'auto',
                        modal: true,
                        classes: {
                            "ui-dialog": "custom-ui-widget-warning",
                            "ui-dialog-titlebar": "custom-ui-widget-header-warning",
                            "ui-dialog-title":"custom-ui-dialog-title",
                            "ui-dialog-buttonpane":"custom-ui-dialog-buttonpane"
                        },
                        buttons: {
                            "<?=$lang[20]?>": function() {
                                $( this ).dialog( "close" );
                                window.location.href = targetUrl;
                                return
                            },
                            "<?=$lang[21]?>": function() {
                                $( this ).dialog( "close" );

                            }
                        }
                    });
                })
        })



    </script>



</head>

<body>
<div id="container">
    <?php require_once"header.php" ?>


    <div id="body">

     <h4><?=$lang[8]?></h4>

        <div id="dialog-confirm" title="<?=$lang[19]?>" style="display: none">
            <p><?=$lang[18]?><span style="float:left; margin:2px 7px 10px 0;"></span><span id="message"></span></p>

        </div>

        <div id="tabs" class="equipment">
            <ul>
                <li><a href="#tabs-1"><?=$lang[1]?></a></li>

                <li><a href="#tabs-2"><?=$lang[2]?></a></li>
                <li><a href="#tabs-3"><?=$lang[3]?></a></li>
                <li><a href="#tabs-4"><?=$lang[4]?></a></li>
                <li><a href="#tabs-5"><?=$lang[5]?></a></li>
                <li><a href="#tabs-6"><?=$lang[6]?></a></li>
                <li><a href="#tabs-7"><?=$lang[7]?></a></li>

            </ul>

            <div id="tabs-1" class="tabs">

                <div class="left-price-layout-real">
                <div class="basic-form form2">
                    <h4><?=$lang[15]?></h4>
                <form method="post" action="prices.php#tabs-1">
                    <input type="hidden" name="goods_type" value="7">

                    <?php
                    if ($error_message) echo ("<div id='error_mess2'>$error_message</div>")
                    ?>
                <div class="form-row">
                    <label for="name"><?=$lang[9]?></label>
                    <input type="text" id="name" name="name" required>
                </div>

                    <div class="form-row">
                        <label for="price"><?=$lang[10]?></label>
                        <input type="number" id="price" name="price" min="0.00"  step="0.01" required>
                    </div>


                    <div class="form-row">
                        <label for="description"><?=$lang[11]?></label>
                        <textarea name="description" id="description" rows="2" cols="20">
                        </textarea>
                    </div>

                    <div id="save-button">
                        <button class="btn btn-success" type="submit"><?=$lang[13]?></button>
                    </div>


                </form>
                </div>
                </div>

                <div class="right-price-layout-real">

                    <?php
                    if ($error_message_update) echo ("<div id='error_mess2'>$error_message_update</div>")
                    ?>

                    <?php
                    $result=$ski->getPricesByGoods(7);

                    for ($i=0;$i<count($result['id']); $i++) {
                        ?>
                        <div class="row-price">
                            <div class="row-price-sub1 "><a class="del" href="prices.php?ident=<?=$result['id'][$i]?>" data-name="СК" title="Скрий цената"><i class="fa fa-times" aria-hidden="true" title="<?=$lang[16]?>" href="prices.php?ident=<?=$result['id'][$i]?>" data="<?=$result['name'][$i]?>"></i></a></i></div>
                            <div class="row-price-sub2"><i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[17]?>"></i></div>
                            <div class="row-price-sub3"><?=$result['name'][$i]?></div>
                            <div class="row-price-sub4"><?=$result['price'][$i]?> <?=$_SESSION['currency']?></div>
                            <div class="row-price-sub5"><?=$result['description'][$i]?></div>
                        </div>
                        <div class="edit-form">

                            <form method="post" action="prices.php#tabs-1">
                                <input type="hidden" name="update_goods" value="<?=$result['id'][$i]?>">
                                <input type="hidden" name="update_goods_type" value="<?=$result['goods_type'][$i]?>">


                                <div class="form-row">
                                    <label for="name"><?=$lang[9]?></label>
                                    <input type="text" id="name" name="name" required value="<?=$result['name'][$i]?>">
                                </div>

                                <div class="form-row">
                                    <label for="price"><?=$lang[10]?></label>
                                    <input type="number" id="price" name="price" min="0.00"  step="0.01" required value="<?=$result['price'][$i]?>">
                                </div>


                                <div class="form-row">
                                    <label for="description"><?=$lang[11]?></label>
                                    <textarea name="description" id="description" rows="2" cols="20"> <?=$result['description'][$i]?>
                                    </textarea>
                                </div>

                                <div id="save-button">
                                    <button class="btn btn-success" type="submit"><?=$lang[14]?></button>
                                </div>


                            </form>

                        </div>
                    <?php
                    }

                    ?>

                </div>

            </div>

            <div id="tabs-2" class="tabs">
                <div class="left-price-layout-real">
                    <div class="basic-form form2">
                        <h4><?=$lang[15]?></h4>
                        <form method="post" action="prices.php#tabs-2">
                            <input type="hidden" name="goods_type" value="1">

                            <?php
                            if ($error_message) echo ("<div id='error_mess2'>$error_message</div>")
                            ?>
                            <div class="form-row">
                                <label for="name"><?=$lang[9]?></label>
                                <input type="text" id="name" name="name" required>
                            </div>

                            <div class="form-row">
                                <label for="price"><?=$lang[10]?></label>
                                <input type="number" id="price" name="price" min="0.00"  step="0.01" required>
                            </div>


                            <div class="form-row">
                                <label for="description"><?=$lang[11]?></label>
                                <textarea name="description" id="description" rows="2" cols="20">
                        </textarea>
                            </div>

                            <div id="save-button">
                                <button class="btn btn-success" type="submit"><?=$lang[13]?></button>
                            </div>


                        </form>
                    </div>
                </div>

                <div class="right-price-layout-real">

                    <?php
                    if ($error_message_update) echo ("<div id='error_mess2'>$error_message_update</div>")
                    ?>

                    <?php
                    $result=$ski->getPricesByGoods(1);

                    for ($i=0;$i<count($result['id']); $i++) {
                        ?>
                        <div class="row-price">
                            <div class="row-price-sub1"><i class="fa fa-times del" aria-hidden="true" title="<?=$lang[16]?>" href="prices.php?ident=<?=$result['id'][$i]?>#tabs-2" data="<?=$result['name'][$i]?>"></i></div>
                            <div class="row-price-sub2"><i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[17]?>"></i></div>
                            <div class="row-price-sub3"><?=$result['name'][$i]?></div>
                            <div class="row-price-sub4"><?=$result['price'][$i]?> <?=$_SESSION['currency']?></div>
                            <div class="row-price-sub5"><?=$result['description'][$i]?></div>
                        </div>
                        <div class="edit-form">

                            <form method="post" action="prices.php#tabs-2">
                                <input type="hidden" name="update_goods" value="<?=$result['id'][$i]?>">
                                <input type="hidden" name="update_goods_type" value="<?=$result['goods_type'][$i]?>">


                                <div class="form-row">
                                    <label for="name"><?=$lang[9]?></label>
                                    <input type="text" id="name" name="name" required value="<?=$result['name'][$i]?>">
                                </div>

                                <div class="form-row">
                                    <label for="price"><?=$lang[10]?></label>
                                    <input type="number" id="price" name="price" min="0.00"  step="0.01" required value="<?=$result['price'][$i]?>">
                                </div>


                                <div class="form-row">
                                    <label for="description"><?=$lang[11]?></label>
                                    <textarea name="description" id="description" rows="2" cols="20"> <?=$result['description'][$i]?>
                                    </textarea>
                                </div>

                                <div id="save-button">
                                    <button class="btn btn-success" type="submit"><?=$lang[14]?></button>
                                </div>


                            </form>

                        </div>
                        <?php
                    }

                    ?>

                </div>


            </div>

            <div id="tabs-3" class="tabs">
                <div class="left-price-layout-real">
                    <div class="basic-form form2">
                        <h4><?=$lang[15]?></h4>
                        <form method="post" action="prices.php#tabs-3">
                            <input type="hidden" name="goods_type" value="4">

                            <?php
                            if ($error_message) echo ("<div id='error_mess2'>$error_message</div>")
                            ?>
                            <div class="form-row">
                                <label for="name"><?=$lang[9]?></label>
                                <input type="text" id="name" name="name" required>
                            </div>

                            <div class="form-row">
                                <label for="price"><?=$lang[10]?></label>
                                <input type="number" id="price" name="price" min="0.00"  step="0.01" required>
                            </div>


                            <div class="form-row">
                                <label for="description"><?=$lang[11]?></label>
                                <textarea name="description" id="description" rows="2" cols="20">
                        </textarea>
                            </div>

                            <div id="save-button">
                                <button class="btn btn-success" type="submit"><?=$lang[13]?></button>
                            </div>


                        </form>
                    </div>
                </div>

                <div class="right-price-layout-real">

                    <?php
                    if ($error_message_update) echo ("<div id='error_mess2'>$error_message_update</div>")
                    ?>

                    <?php
                    $result=$ski->getPricesByGoods(4);

                    for ($i=0;$i<count($result['id']); $i++) {
                        ?>
                        <div class="row-price">
                            <div class="row-price-sub1"><i class="fa fa-times del" aria-hidden="true" title="<?=$lang[16]?>" href="prices.php?ident=<?=$result['id'][$i]?>#tabs-3" data="<?=$result['name'][$i]?>"></i></div>
                            <div class="row-price-sub2"><i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[17]?>"></i></div>
                            <div class="row-price-sub3"><?=$result['name'][$i]?></div>
                            <div class="row-price-sub4"><?=$result['price'][$i]?> <?=$_SESSION['currency']?></div>
                            <div class="row-price-sub5"><?=$result['description'][$i]?></div>
                        </div>
                        <div class="edit-form">

                            <form method="post" action="prices.php#tabs-3">
                                <input type="hidden" name="update_goods" value="<?=$result['id'][$i]?>">
                                <input type="hidden" name="update_goods_type" value="<?=$result['goods_type'][$i]?>">


                                <div class="form-row">
                                    <label for="name"><?=$lang[9]?></label>
                                    <input type="text" id="name" name="name" required value="<?=$result['name'][$i]?>">
                                </div>

                                <div class="form-row">
                                    <label for="price"><?=$lang[10]?></label>
                                    <input type="number" id="price" name="price" min="0.00"  step="0.01" required value="<?=$result['price'][$i]?>">
                                </div>


                                <div class="form-row">
                                    <label for="description"><?=$lang[11]?></label>
                                    <textarea name="description" id="description" rows="2" cols="20"> <?=$result['description'][$i]?>
                                    </textarea>
                                </div>

                                <div id="save-button">
                                    <button class="btn btn-success" type="submit"><?=$lang[14]?></button>
                                </div>


                            </form>

                        </div>
                        <?php
                    }

                    ?>

                </div>
            </div>

            <div id="tabs-4" class="tabs">
                <div class="left-price-layout-real">
                    <div class="basic-form form2">
                        <h4><?=$lang[15]?></h4>
                        <form method="post" action="prices.php#tabs-4">
                            <input type="hidden" name="goods_type" value="3">

                            <?php
                            if ($error_message) echo ("<div id='error_mess2'>$error_message</div>")
                            ?>
                            <div class="form-row">
                                <label for="name"><?=$lang[9]?></label>
                                <input type="text" id="name" name="name" required>
                            </div>

                            <div class="form-row">
                                <label for="price"><?=$lang[10]?></label>
                                <input type="number" id="price" name="price" min="0.00"  step="0.01" required>
                            </div>


                            <div class="form-row">
                                <label for="description"><?=$lang[11]?></label>
                                <textarea name="description" id="description" rows="2" cols="20">
                        </textarea>
                            </div>

                            <div id="save-button">
                                <button class="btn btn-success" type="submit"><?=$lang[13]?></button>
                            </div>


                        </form>
                    </div>
                </div>

                <div class="right-price-layout-real">

                    <?php
                    if ($error_message_update) echo ("<div id='error_mess2'>$error_message_update</div>")
                    ?>

                    <?php
                    $result=$ski->getPricesByGoods(3);

                    for ($i=0;$i<count($result['id']); $i++) {
                        ?>
                        <div class="row-price">
                            <div class="row-price-sub1"><i class="fa fa-times del" aria-hidden="true" title="<?=$lang[16]?>" href="prices.php?ident=<?=$result['id'][$i]?>#tabs-4" data="<?=$result['name'][$i]?>"></i></div>
                            <div class="row-price-sub2"><i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[17]?>"></i></div>
                            <div class="row-price-sub3"><?=$result['name'][$i]?></div>
                            <div class="row-price-sub4"><?=$result['price'][$i]?> <?=$_SESSION['currency']?></div>
                            <div class="row-price-sub5"><?=$result['description'][$i]?></div>
                        </div>
                        <div class="edit-form">

                            <form method="post" action="prices.php#tabs-4">
                                <input type="hidden" name="update_goods" value="<?=$result['id'][$i]?>">
                                <input type="hidden" name="update_goods_type" value="<?=$result['goods_type'][$i]?>">


                                <div class="form-row">
                                    <label for="name"><?=$lang[9]?></label>
                                    <input type="text" id="name" name="name" required value="<?=$result['name'][$i]?>">
                                </div>

                                <div class="form-row">
                                    <label for="price"><?=$lang[10]?></label>
                                    <input type="number" id="price" name="price" min="0.00"  step="0.01" required value="<?=$result['price'][$i]?>">
                                </div>


                                <div class="form-row">
                                    <label for="description"><?=$lang[11]?></label>
                                    <textarea name="description" id="description" rows="2" cols="20"> <?=$result['description'][$i]?>
                                    </textarea>
                                </div>

                                <div id="save-button">
                                    <button class="btn btn-success" type="submit"><?=$lang[14]?></button>
                                </div>


                            </form>

                        </div>
                        <?php
                    }

                    ?>

                </div>
            </div>

            <div id="tabs-5" class="tabs">
                <div class="left-price-layout-real">
                    <div class="basic-form form2">
                        <h4><?=$lang[15]?></h4>
                        <form method="post" action="prices.php#tabs-5">
                            <input type="hidden" name="goods_type" value="5">

                            <?php
                            if ($error_message) echo ("<div id='error_mess2'>$error_message</div>")
                            ?>
                            <div class="form-row">
                                <label for="name"><?=$lang[9]?></label>
                                <input type="text" id="name" name="name" required>
                            </div>

                            <div class="form-row">
                                <label for="price"><?=$lang[10]?></label>
                                <input type="number" id="price" name="price" min="0.00"  step="0.01" required>
                            </div>


                            <div class="form-row">
                                <label for="description"><?=$lang[11]?></label>
                                <textarea name="description" id="description" rows="2" cols="20">
                        </textarea>
                            </div>

                            <div id="save-button">
                                <button class="btn btn-success" type="submit"><?=$lang[13]?></button>
                            </div>


                        </form>
                    </div>
                </div>

                <div class="right-price-layout-real">

                    <?php
                    if ($error_message_update) echo ("<div id='error_mess2'>$error_message_update</div>")
                    ?>

                    <?php
                    $result=$ski->getPricesByGoods(5);

                    for ($i=0;$i<count($result['id']); $i++) {
                        ?>
                        <div class="row-price">
                            <div class="row-price-sub1"><i class="fa fa-times del" aria-hidden="true" title="<?=$lang[16]?>" href="prices.php?ident=<?=$result['id'][$i]?>#tabs-5" data="<?=$result['name'][$i]?>"></i></div>
                            <div class="row-price-sub2"><i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[17]?>"></i></div>
                            <div class="row-price-sub3"><?=$result['name'][$i]?></div>
                            <div class="row-price-sub4"><?=$result['price'][$i]?> <?=$_SESSION['currency']?></div>
                            <div class="row-price-sub5"><?=$result['description'][$i]?></div>
                        </div>
                        <div class="edit-form">

                            <form method="post" action="prices.php#tabs-5">
                                <input type="hidden" name="update_goods" value="<?=$result['id'][$i]?>">
                                <input type="hidden" name="update_goods_type" value="<?=$result['goods_type'][$i]?>">


                                <div class="form-row">
                                    <label for="name"><?=$lang[9]?></label>
                                    <input type="text" id="name" name="name" required value="<?=$result['name'][$i]?>">
                                </div>

                                <div class="form-row">
                                    <label for="price"><?=$lang[10]?></label>
                                    <input type="number" id="price" name="price" min="0.00"  step="0.01" required value="<?=$result['price'][$i]?>">
                                </div>


                                <div class="form-row">
                                    <label for="description"><?=$lang[11]?></label>
                                    <textarea name="description" id="description" rows="2" cols="20"> <?=$result['description'][$i]?>
                                    </textarea>
                                </div>

                                <div id="save-button">
                                    <button class="btn btn-success" type="submit"><?=$lang[14]?></button>
                                </div>


                            </form>

                        </div>
                        <?php
                    }

                    ?>

                </div>
            </div>

            <div id="tabs-6" class="tabs">
                <div class="left-price-layout-real">
                    <div class="basic-form form2">
                        <h4><?=$lang[15]?></h4>
                        <form method="post" action="prices.php#tabs-6">
                            <input type="hidden" name="goods_type" value="6">

                            <?php
                            if ($error_message) echo ("<div id='error_mess2'>$error_message</div>")
                            ?>
                            <div class="form-row">
                                <label for="name"><?=$lang[9]?></label>
                                <input type="text" id="name" name="name" required>
                            </div>

                            <div class="form-row">
                                <label for="price"><?=$lang[10]?></label>
                                <input type="number" id="price" name="price" min="0.00"  step="0.01" required>
                            </div>


                            <div class="form-row">
                                <label for="description"><?=$lang[11]?></label>
                                <textarea name="description" id="description" rows="2" cols="20">
                        </textarea>
                            </div>

                            <div id="save-button">
                                <button class="btn btn-success" type="submit"><?=$lang[13]?></button>
                            </div>


                        </form>
                    </div>
                </div>

                <div class="right-price-layout-real">

                    <?php
                    if ($error_message_update) echo ("<div id='error_mess2'>$error_message_update</div>")
                    ?>

                    <?php
                    $result=$ski->getPricesByGoods(6);

                    for ($i=0;$i<count($result['id']); $i++) {
                        ?>
                        <div class="row-price">
                            <div class="row-price-sub1"><i class="fa fa-times del" aria-hidden="true" title="<?=$lang[16]?>" href="prices.php?ident=<?=$result['id'][$i]?>#tabs-6" data="<?=$result['name'][$i]?>"></i></div>
                            <div class="row-price-sub2"><i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[17]?>"></i></div>
                            <div class="row-price-sub3"><?=$result['name'][$i]?></div>
                            <div class="row-price-sub4"><?=$result['price'][$i]?> <?=$_SESSION['currency']?></div>
                            <div class="row-price-sub5"><?=$result['description'][$i]?></div>
                        </div>
                        <div class="edit-form">

                            <form method="post" action="prices.php#tabs-6">
                                <input type="hidden" name="update_goods" value="<?=$result['id'][$i]?>">
                                <input type="hidden" name="update_goods_type" value="<?=$result['goods_type'][$i]?>">


                                <div class="form-row">
                                    <label for="name"><?=$lang[9]?></label>
                                    <input type="text" id="name" name="name" required value="<?=$result['name'][$i]?>">
                                </div>

                                <div class="form-row">
                                    <label for="price"><?=$lang[10]?></label>
                                    <input type="number" id="price" name="price" min="0.00"  step="0.01" required value="<?=$result['price'][$i]?>">
                                </div>


                                <div class="form-row">
                                    <label for="description"><?=$lang[11]?></label>
                                    <textarea name="description" id="description" rows="2" cols="20"> <?=$result['description'][$i]?>
                                    </textarea>
                                </div>

                                <div id="save-button">
                                    <button class="btn btn-success" type="submit"><?=$lang[14]?></button>
                                </div>


                            </form>

                        </div>
                        <?php
                    }

                    ?>

                </div>
            </div>

            <div id="tabs-7" class="tabs">
                <div class="left-price-layout-real">
                    <div class="basic-form form2">
                        <h4><?=$lang[15]?></h4>
                        <form method="post" action="prices.php#tabs-7">
                            <input type="hidden" name="goods_type" value="99">

                            <?php
                            if ($error_message) echo ("<div id='error_mess2'>$error_message</div>")
                            ?>
                            <div class="form-row">
                                <label for="name"><?=$lang[9]?></label>
                                <input type="text" id="name" name="name" required>
                            </div>

                            <div class="form-row">
                                <label for="price"><?=$lang[10]?></label>
                                <input type="number" id="price" name="price" min="0.00"  step="0.01" required>
                            </div>


                            <div class="form-row">
                                <label for="description"><?=$lang[11]?></label>
                                <textarea name="description" id="description" rows="2" cols="20">
                        </textarea>
                            </div>

                            <div id="save-button">
                                <button class="btn btn-success" type="submit"><?=$lang[13]?></button>
                            </div>


                        </form>
                    </div>
                </div>

                <div class="right-price-layout-real">

                    <?php
                    if ($error_message_update) echo ("<div id='error_mess2'>$error_message_update</div>")
                    ?>

                    <?php
                    $result=$ski->getPricesByGoods(99);

                    for ($i=0;$i<count($result['id']); $i++) {
                        ?>
                        <div class="row-price">
                            <div class="row-price-sub1"><i class="fa fa-times del" aria-hidden="true" title="<?=$lang[16]?>" href="prices.php?ident=<?=$result['id'][$i]?>#tabs-7" data="<?=$result['name'][$i]?>"></i></div>
                            <div class="row-price-sub2"><i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[17]?>"></i></div>
                            <div class="row-price-sub3"><?=$result['name'][$i]?></div>
                            <div class="row-price-sub4"><?=$result['price'][$i]?> <?=$_SESSION['currency']?></div>
                            <div class="row-price-sub5"><?=$result['description'][$i]?></div>
                        </div>
                        <div class="edit-form">

                            <form method="post" action="prices.php#tabs-6">
                                <input type="hidden" name="update_goods" value="<?=$result['id'][$i]?>">
                                <input type="hidden" name="update_goods_type" value="<?=$result['goods_type'][$i]?>">


                                <div class="form-row">
                                    <label for="name"><?=$lang[9]?></label>
                                    <input type="text" id="name" name="name" required value="<?=$result['name'][$i]?>">
                                </div>

                                <div class="form-row">
                                    <label for="price"><?=$lang[10]?></label>
                                    <input type="number" id="price" name="price" min="0.00"  step="0.01" required value="<?=$result['price'][$i]?>">
                                </div>


                                <div class="form-row">
                                    <label for="description"><?=$lang[11]?></label>
                                    <textarea name="description" id="description" rows="2" cols="20"> <?=$result['description'][$i]?>
                                    </textarea>
                                </div>

                                <div id="save-button">
                                    <button class="btn btn-success" type="submit"><?=$lang[14]?></button>
                                </div>


                            </form>

                        </div>
                        <?php
                    }

                    ?>

                </div>
            </div>

        </div>


    </div>


    <div id="footer">
        <?php require_once"footer.php" ?>
    </div>


</div>


</body>
</html>