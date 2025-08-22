<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 1/18/2018
 * Time: 10:43 AM
 */



require_once"include.php";


$permission=$_SESSION['permission'];
$language=$_SESSION['language'];

// permission check
$k=2&$permission;

if ($k==0)
{
    // if don't permission, invoke error handler
    header("Location: logout.php");
    exit();
};

//end of permission check



//page lang settings

//       TODO Да се направи превод на немси и английски

switch ($language) {
    case 'bg':
        $lang[0]="Ski rental software" ;
        $lang[1]="Код:" ;
        $lang[2]="Ски" ;
        $lang[3]="Сноуборд" ;
        $lang[4]="Обувки" ;
        $lang[5]="Щеки" ;
        $lang[6]="Автомати" ;
        $lang[7]="Каска" ;
        $lang[8]="Други" ;
        $lang[9]="Марка*" ;
        $lang[10]="Тип ски*";
        $lang[11]="Модел";
        $lang[12]="Мъжки/Дамски/Детски";
        $lang[13]="Ценова категория*";
        $lang[14]="Автомати";
        $lang[15]="Дължина см.*";
        $lang[16]="Допълнителни опции";
        $lang[17]="Широчина връх мм.";
        $lang[18]="Широчина среда мм.";
        $lang[19]="Широчина край мм.";
        $lang[20]="Радиус м.";
        $lang[21]="Тегло гр.";
        $lang[22]="Компетентност";
        $lang[23]="Сериен номер";
        $lang[24]="Брой използвания";
        $lang[25]="Стар инвентарен номер";
        $lang[26]="Описание";
        $lang[27]="Година на производство";
        $lang[28]="В употреба";
        $lang[29]="Номер";
        $lang[30]="Марка";
        $lang[31]="Модел";
        $lang[32]="Тип";
        $lang[33]="Снимка";
        $lang[34]="Редактирай";
        $lang[35]="Изтрий";
        $lang[36]="Още информация";
        $lang[37]="Дата на запис в системата";
        $lang[38]="Да";
        $lang[39]="Не";
        $lang[40]="Изтрий";
        $lang[41]="Отказ";
        $lang[42]="Да бъде ли изтрит артикул:";
        $lang[43]="Внимание!";
        $lang[44]="Успешно обновена информация за артикул ";
        $lang[45]="Изтрит артикул ";
        $lang[46]="Добавен е нов артикул ";
        $lang[47]="Изтрий снимката";
        $lang[48]="Запиши";
        $lang[49]="Изчисти";

        $lang[50]="Мъжки/Дамски/Детски";
        $lang[51]="Цена";
        $lang[52]="Автомати";
        $lang[53]="Налични в гардероб";
        $lang[54]="Местонахождение в гардероб";
        $lang[55]="В полето \"Mарка*\" изберете марка от подсказващия текст!";

        $lang[56]="Извън депото";
        $lang[57]="Извън употреба";


        break;
    case 'de':
        $lang[0]="Ski rental software" ;


        break;
    default:
        $lang[0]="Ski rental software" ;
        $lang[1]="Code:";

        $lang[9]="Brand*:" ;

        $lang[16]="More option";

        $lang[48]="Save";
        $lang[49]="Reset";


}

//end of page lang settings

$error="";
$message="";

$ski = new  Ski($DBH);


//TODO полето in_depot в базата данни е излишно, може да се замести от полето where_in_depot. Да се махне излишното поле

//Save new record
$id = $_POST['id'] ?? null;   // will be null if key missing
$type = $_POST['type'] ?? null;
$brand = $_POST['brand'] ?? null;

if ($id=="" AND $type AND $brand)
{
    $lastInsertID= $ski->insertSki(
        $_POST['equipment_type'],
        $_POST['type'],
        $_POST['brand'],
        $_POST['model'],
        $_POST['gender'],
        $_POST['price-category'],
        $_POST['binding-id'],
        $_POST['lengths'],
        $_POST['sidecut-top'],
        $_POST['sidecut-weist'],
        $_POST['sidecut-tail'],
        $_POST['radius'],
        $_POST['weight'],
        $_POST['ability'],
        $_POST['serial-number'],
        $_POST['number-of-uses'],
        $_POST['private-number'],
        $_POST['description'],
        $_POST['year-of-manufacture'],
      '1', //$_POST['in_depot']==NULL ? '0' : $_POST['in_depot'],
        $_POST['where_in_depot'],
        $_POST['no-use']==NULL ? '0' : $_POST['no-use']
    );
    $error=$ski->skiError;
    if ($error=="")
    {
        $parameters=$_POST['equipment_type'];
        $simpleLog->logDescription($liID, $_SESSION['id'], 10, $parameters,$lastInsertID); //10- Save new item items
        $message=$lang[46].Ski::buildItemNumber($_POST['equipment_type'],$lastInsertID, $_SESSION['company']);
    }
}
//End of save new record

$brand = $_POST['brand'] ?? null;
//Update record
if ($id>0 AND $type AND $brand)
{
    $ski->updateSkis(
        $_POST['id'],
        $_POST['equipment_type'],
        $_POST['type'],
        $_POST['brand'],
        $_POST['model'],
        $_POST['gender'],
        $_POST['price-category'],
        $_POST['binding-id'],
        $_POST['lengths'],
        $_POST['sidecut-top'],
        $_POST['sidecut-weist'],
        $_POST['sidecut-tail'],
        $_POST['radius'],
        $_POST['weight'],
        $_POST['ability'],
        $_POST['serial-number'],
        $_POST['number-of-uses'],
        $_POST['private-number'],
        $_POST['description'],
        $_POST['year-of-manufacture'],
        $_POST['where_in_depot'],
        '1', //$_POST['in_depot']==NULL ? '0' : $_POST['in_depot'],
        $_POST['no-use']==NULL ? '0' : $_POST['no-use']
    );
    $error=$ski->skiError;
    if ($error=="")
    {
        $parameters=$_POST['equipment_type'];
        $simpleLog->logDescription($liID, $_SESSION['id'], 11, $parameters,$_POST['id']); //11- Update a items
        $message=$lang[44].Ski::buildItemNumber($_POST['equipment_type'],$_POST['id'], $_SESSION['company']);
    }
}
//End of update record

//Delete ski
$ident=$_GET['ident']?? null;
if($ident!=null)
{
    if ($ski->deleteSki($_GET['ident']))
    {
        $simpleLog->logDescription($liID, $_SESSION['id'], 12, 3, $_GET['ident']); //12- Delete items
        $message=$lang[45].Ski::buildItemNumber(1,$_GET['ident'], $_SESSION['company']);
    }
}

//Get all ski
$result = $ski->getSkis();

$json_str=json_encode($result);

$json_str=str_replace("null","\"\"", $json_str);  //за да не показваме null на клиента, го заменяме с ""

//$json_str=json_encode($json_str);



//End of get all binding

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

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.16/datatables.min.css"/>

    <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.16/datatables.min.js"></script>

    <!-- tabs (jquery ui tabs) scripts -->
    <script>
        $( function() {
            $( "#tabs" ).tabs({
                active: 0,
                beforeActivate: function(event, ui) {
                    location.href = ui.newTab.find("a").attr("href");
                }
            });

        } );

    </script>

    <?php
    //TODO да се провери в бъдеще дали се използва скрипта. common_ajax.php. Той служеше за autocomplete на марките ски
    ?>

    <!-- togle content script -->
    <script>

        $(document).ready(function () {
            var flag = true;
            $("#advanced-field-link").click(function(){
                $("#advanced-field").toggle(600,
                    function(){
                        if (flag)
                        {
                            $("#plusminus").text('-');
                            flag = false;
                        }
                        else
                        {
                            $("#plusminus").text('+');
                            flag = true;
                        }
                    }
                );
            });
        })

    </script>



    <!-- datatables scripts -->
    <script>
  <?php
     //TODO Автоматите за всеки чифт ски да се направят връзка към страницата с автомати
     //TODO Ако дадени автомати вече са заети да не могат да се ползват за други ски
   ?>
        function format ( d ) {
            if (d["no-use"]==1) {
                use="<?=$lang[38]?>";
            }
            else {
                use="<?=$lang[39]?>";
            }


            // `d` is the original data object for the row
            return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                '<tr>'+
                '<td><?=$lang[12]?>:</td>'+
                '<td>'+d.gender_name+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[13]?>:</td>'+
                '<td>'+d.price_name+' ('+d.price_value+' <?=$_SESSION['currency']?>)</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[54]?>:</td>'+
                '<td>'+d.where_in_depot_autocomplete+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[14]?>:</td>'+
                '<td>'+d.binding_number+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[15]?>:</td>'+
                '<td>'+d.lengths+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[17]?>:</td>'+
                '<td>'+d['sidecut-top']+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[18]?>:</td>'+
                '<td>'+d['sidecut-weist']+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[19]?>:</td>'+
                '<td>'+d['sidecut-tail']+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[20]?>:</td>'+
                '<td>'+d['radius']+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[21]?>:</td>'+
                '<td>'+d.weight+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[23]?>:</td>'+
                '<td>'+d["serial-number"]+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[24]?>:</td>'+
                '<td>'+d["number-of-uses"]+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[25]?>:</td>'+
                '<td>'+d["private-number"]+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[26]?>:</td>'+
                '<td>'+d.description+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[27]?>:</td>'+
                '<td>'+d["year-of-manufacture"]+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[37]?>:</td>'+
                '<td>'+d["date-in-system"]+'</td>'+
                '</tr>'+
                '<tr>'+
                '<td><?=$lang[28]?>:</td>'+
                '<td>'+use+'</td>'+
                '</tr>'+
                '</table>';
        }


        var dataSet= <?=$json_str?>;

        $(document).ready(function() {

            var table = $('#example').DataTable( {

                data: dataSet,
                "columns": [
                    {
                        "className":      'details-control',
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": '',
                        "render": function () {return '<i class="fa fa-plus-square" aria-hidden="true" title="<?=$lang[36]?>"></i>';},
                        "width":"15px"
                    },
                    { "data": "number" },
                    { "data": "brand_autocomplete" },
                    { "data": "model" },
                    { "data": "type_name"},
                    { "data": "image_html"},
                    {
                        "data": "where_in_depot",
                        "visible": false,
                        "searchable": true
                    },
                    {
                        "data": "no-use",
                        "visible": false,
                        "searchable": true
                    },
                    {
                        "className":      'edit-control',
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": '',
                        "render": function () {return '<i class="fa fa-pencil-square-o" aria-hidden="true" title="<?=$lang[34]?>"></i>';},
                        "width":"15px"
                    },
                    {
                        "className":      'delete-control',
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": '',
                        "render": function () {return '<i class="fa fa-times del" aria-hidden="true" title="<?=$lang[35]?>" href="equipment_binding.php?ident=5" data="A7"></i>';},
                        "width":"15px"
                    }

                ],
                "order": [[ 0, 'desc' ]],
                "language": {<?=$lang['datatables']?>},
                "rowId": 'array_id',
                "createdRow": function( row, data, dataIndex ) {
                    if ( data['no-use'] == 0 ) {
                        $(row).addClass('row_no_use');
                    }
                    if ( data['where_in_depot'] == 0 || data['where_in_depot'] == null) {
                        $(row).addClass('row_out_of_depot');
                    }
                }

            } );





            // Add event listener for opening and closing details
            $('#example tbody').on('click', 'td.details-control', function () {
                var tr = $(this).closest('tr');
                var row = table.row( tr );
                var tdi = tr.find("i.fa");



                if ( row.child.isShown() ) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                    tdi.first().removeClass('fa-minus-square');
                    tdi.first().addClass('fa-plus-square');
                }
                else {
                    // Open this row
                    row.child( format(row.data()) ).show();
                    tr.addClass('shown');
                    tdi.first().removeClass('fa-plus-square');
                    tdi.first().addClass('fa-minus-square');
                }
            } );

            $('#example tbody').on('click', 'td.edit-control', function () {
                var array_id = table.row( this ).id();
                $("#edit_number").text(dataSet[array_id]['number']);
                $("#edit_number_div").show();

                if (dataSet[array_id]['image_html']!="") {
                    $("#picture_place").html(dataSet[array_id]['image_html']);
                    $("#picture_div").show();
                }
                else{
                    $("#picture_div").hide();
                }





                //console.log(dataSet['array_id']);
                // fuction javascript object(json) to web form
                update_record(dataSet[array_id], "formOne");


                $("#advanced-field").show(600,
                    function(){
                        $("#plusminus").text('-');
                        flag = false;
                    });

            } );

            $('#example tbody').on('click', 'td.delete-control', function () {
                var delete_id = table.row( this ).id();

                var targetUrl = "<?=basename($_SERVER["SCRIPT_FILENAME"])?>"+'?ident='+dataSet[delete_id]['id'];
                var name = dataSet[delete_id]['number'];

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
                        "<?=$lang[40]?>": function() {
                            $( this ).dialog( "close" );
                            window.location.href = targetUrl;
                            return
                        },
                        "<?=$lang[41]?>": function() {
                            $( this ).dialog( "close" );

                        }
                    }
                });

                //console.log(dataSet['array_id']);


            } );

            //Add filter function for "no in use" and "out of depot"
            $.fn.dataTableExt.afnFiltering.push(function(oSettings, aData, iDataIndex) {
                var checked1 = $('#checkbox1').is(':checked');
                var checked2 = $('#checkbox2').is(':checked');

                if (!checked1 && !checked2)
                {
                    return true;
                }

                if (checked1 && checked2)
                {

                    if ((aData[7] == '0' || aData[7]  === "") && (aData[6] == '0' || aData[6] === "")) {
                        return true;
                    }
                    else
                    {
                        return false;
                    }
                }

                if (checked1 || checked2)
                {
                    if (checked1)
                    {
                        if (aData[6] == '0' || aData[6] === "") {
                            return true;
                        }
                        else
                        {
                            return false;
                        }
                    }

                    if (checked2)
                    {
                        if (aData[7] == '0' || aData[7] === "") {
                            return true;
                        }
                        else
                        {
                            return false;
                        }
                    }

                }



            });


            $('#checkbox1').on("click", function(e) {

                table.draw();
            });

            $('#checkbox2').on("click", function(e) {

                table.draw();
            });

        } );
    </script>

    <!--reset all form field -->
    <script>
        //reset button don't clear hidden fileds in form
        $(document).ready(function() {
            $(".btn-reset").click(function () {
                $('input[name=id]').val('');
                $('input[name=brand]').val('');
                $("#edit_number_div").hide();
                $("#picture_div").hide();
                return true;
            });
        });
    </script>


    <!-- form validation -->
    <script>

        var alertWindow = function(element, mess) {
            $('#message1').text(mess);
            $( "#"+element ).dialog({
                minWidth: 600,
                minHeight: 'auto',
                modal: true,
                classes: {
                    "ui-dialog": "custom-ui-widget-warning",
                    "ui-dialog-titlebar": "custom-ui-widget-header-warning",
                    "ui-dialog-title":"custom-ui-dialog-title"
                },
                position: {
                    my: "left top",
                    at: "left top",
                    of: "#formOne"
                }
            });
        }


        $(document).ready(function() {
        $( "#formOne" ).submit(function( event ) {

            var alert_err=''
            var x=$("#brand").val();


            if (x.length==0)
            {
                alert_err=alert_err+'<?=$lang[55]?>\r'
            }

            if (alert_err!='')
            {

                 alertWindow("dialog-confirm1", alert_err);
                event.preventDefault();
            }
            return ;
        });
        });

    </script>


</head>

<body>
<div id="container">
    <?php require_once"header.php" ?>



    <div id="body">



        <div id="tabs" class="equipment">
            <ul>
                <li><a href="#tabs-1"><?=$lang[2]?></a></li>
                <li><a href="equipment_snowboard.php"><?=$lang[3]?></a></li>
                <li><a href="equipment_boots.php"><?=$lang[4]?></a></li>
                <li><a href="equipment_poles.php"><?=$lang[5]?></a></li>
                <li><a href="equipment_binding.php"><?=$lang[6]?></a></li>
                <li><a href="equipment_helmet.php"><?=$lang[7]?></a></li>
                <li><a href="equipment_more.php"><?=$lang[8]?></a></li>
            </ul>


            <div id="tabs-2" class="tabs">

                <div id="dialog-confirm" title="<?=$lang[43]?>" style="display: none">
                    <p><?=$lang[42]?><span style="float:left; margin:2px 7px 10px 0;"></span><span id="message"></span></p>

                </div>
                <?php
                if ($error!="") echo ("<p class=\"baseText1red pWarn\">$error</p>");
                ?>

                <?php
                if ($message!="") echo ("<p class=\"baseText1Green pWarn\">$message</p>");
                ?>

                <div class="left-price-layout">
                    <table id="example" class="display" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <th></th>
                            <th><?=$lang[29]?></th>
                            <th><?=$lang[30]?></th>
                            <th><?=$lang[31]?></th>
                            <th><?=$lang[32]?></th>
                            <th><?=$lang[33]?></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th></th>
                            <th><?=$lang[29]?></th>
                            <th><?=$lang[30]?></th>
                            <th><?=$lang[31]?></th>
                            <th><?=$lang[32]?></th>
                            <th><?=$lang[33]?></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        </tfoot>
                    </table>

                     <div id="filter_block1">
                       <div class="filter_block_row1">
                        <label for="checkbox1"><?=$lang[56]?></label>
                        <input type="checkbox" id="checkbox1" name="checkbox1" value="1">
                       </div>

                        <div class="filter_block_row1">
                            <label for="checkbox2"><?=$lang[57]?></label>
                            <input type="checkbox" id="checkbox2" name="checkbox2" value="1">
                        </div>
                     </div>

                </div>

                <div class="right-price-layout">
                    <div id="dialog-confirm1" title="<?=$lang[43]?>" style="display: none">
                        <p><span style="float:left; margin:2px 7px 10px 0;"></span><span id="message1"></span></p>
                    </div>

                    <div class="basic-form">
                    <form  method="POST"  action="equipment_ski.php" enctype="multipart/form-data" id="formOne">
                        <input type="hidden" name="equipment_type" value="1">
                        <input type="hidden" name="id">

                        <div class="form-row" id="edit_number_div">
                            <label for="number">Номер</label>
                            <p id="edit_number"></p>
                        </div>

                        <div class="form-row">
                            <?php $temp_html=$ski->getSkiTypeHTML(); ?>
                            <label for="type"><?=$lang[10]?></label>
                            <select id="type" name="type" required><?=$temp_html?></select>
                        </div>


                        <div class="form-row">
                            <?php $temp_html=$ski->getSkiBrandHTML(); ?>
                            <label for="brand"><?=$lang[9]?></label>
                            <select id="brand" name="brand" required><?=$temp_html?></select>
                        </div>


                        <div class="form-row">
                            <label for="model"><?=$lang[11]?></label>
                            <input type="text" id="model" name="model">
                        </div>

                        <div class="form-row">
                            <label for="lengths"><?=$lang[15]?></label>
                            <input type="number" id="lengths" name="lengths" required>
                        </div>

                        <div class="form-row">
                            <?php $temp_html=$ski->getSkiGenderHTML(); ?>
                            <label for="gender"><?=$lang[50]?></label>
                            <select id="gender" name="gender"><?=$temp_html?></select>
                        </div>

                        <div class="form-row">
                            <?php $temp_html=$ski->getPriceHTML(1); ?>
                            <label for="price-category"><?=$lang[51]?></label>
                            <select id="price-category" name="price-category"><?=$temp_html?></select>
                        </div>




                        <div id="advanced-field-link"><span id="plusminus">+</span> <?=$lang[16]?></div>

                        <div id="advanced-field">

                            <div class="form-row">
                                <!-- 10485760 byte = 1 MB -->
                                <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
                                <label for=""><?=$lang[33]?></label>
                                <input type="file" name="file[]" multiple="" size="3">
                                <div id="picture_div">
                                    <div id="picture_place"></div>
                                    <div id="delete_picture_checkbox">  <input type="checkbox" name="delete_picture" value="1"> <?=$lang[47]?></div>
                                </div>
                            </div>





                            <div class="form-row">
                                <?php $temp_html=$ski->getAllDepotsRecordsHTML(); ?>
                                <label for="where_in_depot"><?=$lang[54]?></label>
                                <select id="where_in_depot" name="where_in_depot"><?=$temp_html?></select>
                            </div>



                            <div class="form-row">
                                <?php $temp_html=$ski->getBindingByTypeHTML(1); ?>
                                <label for="binding-id"><?=$lang[52]?></label>
                                <select id="binding-id" name="binding-id"><?=$temp_html?></select>
                            </div>



                            <div class="form-row">
                                <label for="sidecut-top"><?=$lang[17]?></label>
                                <input type="number" id="sidecut-top" name="sidecut-top">
                            </div>

                            <div class="form-row">
                                <label for="sidecut-weist"><?=$lang[18]?></label>
                                <input type="number" id="sidecut-weist" name="sidecut-weist">
                            </div>

                            <div class="form-row">
                                <label for="sidecut-tail"><?=$lang[19]?></label>
                                <input type="number" id="sidecut-tail" name="sidecut-tail">
                            </div>

                            <div class="form-row">
                                <label for="radius"><?=$lang[20]?></label>
                                <input type="number" id="radius" name="radius">
                            </div>



                            <div class="form-row">
                                <label for="weight"><?=$lang[21]?></label>
                                <input type="number" id="weight" name="weight">
                            </div>

                            <div class="form-row">
                                <?php $temp_html=$ski->getSkiAbilityHTML(); ?>
                                <label for="ability"><?=$lang[22]?></label>
                                <select id="ability" name="ability"><?=$temp_html?></select>
                            </div>



                            <div class="form-row">
                                <label for="serial-number"><?=$lang[23]?></label>
                                <input type="text" id="serial-number" name="serial-number">
                            </div>

                            <div class="form-row">
                                <label for="number-of-uses"><?=$lang[24]?></label>
                                <input type="number" id="number-of-uses" name="number-of-uses">
                            </div>

                            <div class="form-row">
                                <label for="private-number"><?=$lang[25]?></label>
                                <input type="text" id="private-number" name="private-number">
                            </div>

                            <div class="form-row">
                                <label for="description"><?=$lang[26]?></label>
                                <textarea name="description" id="description" rows="3" cols="20">
                            </textarea>
                            </div>

                            <div class="form-row">
                                <label for="year-of-manufacture"><?=$lang[27]?></label>
                                <input type="number" min="1976" max="<?php echo date('Y') ?>" step="1"  id="year-of-manufacture" name="year-of-manufacture"/>
                            </div>



                            <div class="form-row">
                                <label for="no-use"><?=$lang[28]?></label>
                                <input type="checkbox" id="no-use" name="no-use" value="1" checked>
                            </div>

                        </div>

                        <div id="save-button">
                            <button class="btn btn-success" type="submit"><?=$lang[48]?></button>
                            <button class="btn btn-reset" type="reset"><?=$lang[49]?></button>
                        </div>

                    </form>
                    </div>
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