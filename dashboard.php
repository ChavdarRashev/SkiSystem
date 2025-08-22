<?php
require_once"include.php";


$permission=$_SESSION['permission'];
$language=$_SESSION['language'];


// permission check
$k=1&$permission;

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
        $lang[2]="Ски" ;
        $lang[3]="Сноуборд" ;
        $lang[4]="Обувки" ;
        $lang[5]="Щеки" ;
        $lang[6]="Автомати" ;
        $lang[7]="Каска" ;
        $lang[8]="Други" ;
        $lang[12]="Мъжки/Дамски/Детски";
        $lang[13]="Ценова категория";
        $lang[14]="Автомати";
        $lang[15]="Дължина см.";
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
        $lang[32]="Тип";
        $lang[35]="Пълна информация";
        $lang[36]="Прибави в поръчка";
        $lang[37]="Дата на запис в системата";
        $lang[38]="Да";
        $lang[39]="Не";

        $lang[54]="Местонахождение в гардероб";
        $lang[55]="kkk";
        $lang[56]="Прибави към пакет";

        $lang[57]="См.";
        $lang[58]="Цена";


        //Booots
        $lang[59]="Размер";
        $lang[59]="Размер euro";
        $lang[60]="Размер mondo";
        $lang[61]="Размер uk";
        $lang[62]="Размер us";

        $lang[63]="Твърдост";
        $lang[64]="Last";
        $lang[65]="Размер";
        $lang[66]="Неизвестен код";

        $lang[67]="Грешка. Не може да изберете изминала дата.";
        $lang[68]="Грешка. 'До дата' тряба да е по-голяма или равна на 'От дата'.";
        $lang[69]="Артикул";
        $lang[70]="Пакет";
        $lang[71]="Протектори";
        $lang[72]="Шейни";
        $lang[73]="Очила";
        $lang[74]="Гардероб";
        $lang[75]="Премахни";





        break;
    case 'de':
        $lang[0]="Ski rental software" ; 
        
        break;
    default:
       $lang[0]="Ski rental software" ; 
          
}

//end of page lang settings

$error_message="";
$search_message="";

// Date difference check

$from_date = $_POST['from_date'] ?? '';
    if ($from_date!="")  $from_date_scr=date("d.m.Y", strtotime($_POST['from_date']));
    else {$from_date_scr= date('d.m.Y');}

$to_date = $_POST['from_date'] ?? '';
    if ($to_date!="")  $to_date_scr=date("d.m.Y", strtotime($to_date));
    else {$to_date_scr= date('d.m.Y');}


    //Chek if date is in past
    $date3 = date('d.m.Y'); //today
    //difference between two dates in days
    $diff=Common::dateDifference ($date3, $to_date_scr);
    $diff1=Common::dateDifference ($date3, $from_date_scr);
    if ($diff<0 OR $diff1<0) {$error_message=$lang[67];}
    if ($error_message=="")
    {
        //Check if date is $_POST['to_date'] is bigger from $_POST['from_date']
        $diff2=Common::dateDifference ($from_date_scr,$to_date_scr);
        if ($diff2<0) {
            $error_message = $lang[68];
        }
    }

    if ($error_message!="")
    {
        $_POST['from_date'] = date('d.m.Y');
        $from_date_scr = date('d.m.Y');
        $_POST['to_date'] = date('d.m.Y');
        $to_date_scr = date('d.m.Y');

    }


// End data difference




$ski = new  Ski($DBH);


//Search by code
$json_form='';
$ski_json_str="''";
$correct_packet_number = FALSE;
$searchcode=$_POST["searchcode"] ?? '';
if ($searchcode!="")
{
    $res=$ski->getDataFromNumber($_POST["searchcode"]);


    //TODO да се допише проверка за кода, дали е само цифри и дали принадлежи на тази компания!
    switch  ($res['type']) {
        case 1:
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

            if ($json_form=="[]") {
                $search_message = $lang[66];   //Няма намерени резултати
                $json_form="";
             }
            if ($_POST['searchcode']!="" AND $search_message=="" )
            {
                $correct_packet_number=TRUE;  // Имаме редовен пакет с този номер
            }
            break;
        default:
            $search_message=$lang[66];
    }

}
//end of search by code

//Get all ski
$result = $ski->getSkis();
$json_str=json_encode($result);
$json_str=str_replace("null","\"\"", $json_str);  //за да не показваме null на клиента, го заменяме с ""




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
    <link rel="stylesheet" href="to_add.css" type="text/css" >
    <script type="text/javascript" src="jq-barcode.js"></script>

    <!-- Tabs script-->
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



    <!-- DataPicker script-->
    <script>



        $( function() {
            $.datepicker.setDefaults($.datepicker.regional['sv']);
            $( "#datepicker" ).datepicker({
                dateFormat: "dd.mm.yy",
                altField: "#first_date_hide",
                altFormat: "yy-mm-dd"
            });
            $("#datepicker").datepicker('setDate', "<?=$from_date_scr?>");

            $( "#datepicker1" ).datepicker({
                dateFormat: "dd.mm.yy",
                altField: "#second_date_hide",
                altFormat: "yy-mm-dd"
            });
            $("#datepicker1").datepicker('setDate', "<?=$to_date_scr?>");
        } );
    </script>


    <!-- DataTable script for Search Table-->
    <script>




        var dataSetSearch = <?php echo($ski_json_str); ?>;


        $(document).ready(function() {

            function getItemName (item)
            {
                switch(item) {
                    case 1:
                        return "<?=$lang[2]?>"
                        break;
                    case 2:
                        return "return <?=$lang[6]?>"
                        break;
                    case 3:
                        return "return <?=$lang[4]?>"
                        break;
                    case 4:
                        return "return <?=$lang[3]?>"
                        break;
                    case 5:
                        return "return <?=$lang[5]?>"
                        break;
                    case 6:
                        return "return <?=$lang[7]?>"
                        break;
                    case 7:
                        return "return <?=$lang[70]?>"
                        break;
                    case 8:
                        return "return <?=$lang[71]?>"
                        break;
                    case 9:
                        return "return <?=$lang[72]?>"
                        break;
                    case 10:
                        return "return <?=$lang[73]?>"
                        break;

                }
            }

            <?php
            $temp_html=$ski->getAllDepotsRecordsHTML();
            $temp_html="<select class='select_input' name='where_in_depot'>$temp_html</select>";
            $temp_html=json_encode($temp_html);
            ?>

               var form_select= <?=$temp_html?>;


            var table_search = $('#search_table').DataTable( {

                data: dataSetSearch,
                "columns": [
                    {
                        "className":      'details-control',
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": '',
                        "render": function () {return '<i class="far fa-plus-square" title="<?=$lang[35]?>"></i>';},
                        "width":"15px"
                    },
                    {
                        "data": 'goods_type',
                         //"render": function () {var t = dataSetSearch[0];return getItemName(t.goods_type);}

                    },
                    { "data": "number" },
                    { "data": "brand_autocomplete" },
                    {
                        "className": 'depot-control',
                        "data": null,
                        "render": function () {

                            return form_select
                                              }
                    },
                    { "data": "image_html"},
                    {
                        "className":      'row-control',
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": '',
                        "render": function () {return '<span title="<?=$lang[55]?>" ><i class="far fa-times-circle"></i></span>';},
                        "width":"15px"
                    }


                ],
                "order": [[ 0, 'desc' ]],

                "rowId": 'array_id',
                "createdRow": function( row, data, dataIndex ) {
                    if ( data['no-use'] == 0 ) {
                        $(row).addClass('row_no_use');
                    }
                    if ( data['where_in_depot'] == 0 || data['where_in_depot'] == null) {
                        $(row).addClass('row_out_of_depot');
                    }
                },
                "paging": false,
                "info": false,
                "searching": false,
                fnDrawCallback: function (settings, data) {
                   /*
                    $("#search_table").parent().toggle(settings.fnRecordsDisplay() > 0);
                  */

                }

            } );


            // Add event listener for opening and closing details
            $('#search_table tbody').on('click', 'td.details-control', function () {
                var tr = $(this).closest('tr');
                var row = table_search.row( tr );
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


            $('#search_table tbody').on('click', 'td.row-control', function () {

                table_search
                    .row( $(this).parents('tr') )
                    .remove()
                    .draw();

            } );


            $('#search_table tbody').on('change', '.select_input', function () {

                <?php
                //TODO  След като се избере(промени) къде се намира артикула в гардероба да се udate-ва местоположението на артикула и в отварящите се детайли.
                ?>

               var goods_type=$(this).parent().parent().attr("type");
               var edit_id=$(this).parent().parent().attr("item_id");
               var select = this.value;


                $.ajax({
                    method: "POST",
                    url: "dashboard_depot_ajax.php",
                    data: { goods_type: goods_type, id: edit_id,  select:  select },
                    beforeSend: function() {
                        $(".spinner").show();
                        $(".overlay").show();
                     }
                })
                    .done(function( msg ) {
                        setTimeout( function (){
                                $(".spinner").hide();
                                $(".overlay").hide();
                            }
                            , <?=SPINNER_TIME?> );
                    })
                    .fail(function( jqXHR, textStatus ) {
                        alert( "Request failed: " + textStatus );
                    })


            } );

            <!-- Search by code script-->
            $("#search_form").submit(function(event) {

                <?php
                //TODO  Ако търсененето не върне резултат да се изобрази , какво е търсено и че няма резултат - на един ред в таблицата
                ?>
                /* stop form from submitting normally */
                event.preventDefault();


                var code = $("input[name=searchcode]").val();
                $("input[name=searchcode]").val('');

                /*get data from SkiSystem number. Example 10100123  1- number of version, 01 - company number max 99 company, 001 - item types max 999 types, 23 - id ot items from this type*/
                function getDataFromNumber (number)
                {
                    var data1 = number.substr(1, 2);  //01 or 02 or 30
                    var tem_str= data1.substr(0,1);
                    if (tem_str=='0') {
                        data1 = data1.replace('0', '');
                    }

                    var data2 =  number.substr(3, 3);  //001 or 020 or 200
                     tem_str= data2.substr(0,1);
                     var tem_str2 = data2.substr(1,1);
                     var flag = false;
                    if (tem_str=='0') {
                        data2 = data2.replace('0', '');
                        flag = true;
                    }
                    if (flag && tem_str2=='0')
                    {
                        data2 = data2.replace('0', '');
                    }

                    var data3 =  number.substr(6);


                    var data = {company:data1, type:data2, id:data3};

                    return  data;
                }

                var num=getDataFromNumber (code);

                if (num.type=='7')
                {
                    var url = 'dashboard.php';
                    var form = $('<form action="' + url + '" method="post">' +
                        '<input type="text" name="searchcode" value="' + code + '" />' +
                        '</form>');
                    $('body').append(form);
                    form.submit();
                }
                else {

                    $.ajax({
                        method: "POST",
                        url: 'dashboard_search_ajax.php',
                        data: {code: code},
                        dataType: "json",
                        beforeSend: function () {
                            $(".spinner").show();
                            $(".overlay").show();
                        }
                    })
                        .done(function (msg) {
                            setTimeout(function () {
                                    var result = msg[0];
                                    if (typeof result != 'undefined') {
                                        // console.log(result);
                                        var goods = result['goods_type'];   //  От цифра 1 към текст "ски"
                                        result['goods_type'] = getItemName(result['goods_type']);

                                        var rowNode = table_search
                                            .row.add(result)
                                            .draw()
                                            .node();

                                        $(rowNode).attr("type", goods);
                                        $(rowNode).attr("item_id", result['id']);


                                        //console.log(rowNode);
                                        // debugger;

                                        rowNode.querySelector('select').value = result['where_in_depot'];  //Избира се правилния селект
                                    }


                                    $(".spinner").hide();
                                    $(".overlay").hide();
                                }
                                , 0);
                        })
                        .fail(function (jqXHR, textStatus) {
                            alert("Request failed: " + textStatus);
                        })

                }
                return false;
            });

        } );
    </script>

   <!--  Print job -->
    <script>

        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }

        $(function() {

            $('#printer').click(function() {
                $( "#print_text" ).dialog({
                    width: 240,
                    height:320
                });

            })



        })

    </script>

</head>

<body>
	<div id="container">
   <?php require_once"header.php" ?>


  <div id="body">

    <div id="dashboard_container">

        <div class="overlay"></div>
        <div class="spinner"><i class="fas fa-snowflake fa-5x fa-pulse"></i></div>

        <div class="left_dashboard_layout">

            <?php
            $new_order=$_POST['new_order'] ?? '';
            $searchcode=$_POST['searchcode'] ?? '';
             if ($new_order=="1") {
                ?>

                <p class="success_message">Успешен запис на поръчка <?=$_POST['searchcode']?></p>

                <?php
               }
               ?>




            <div id="search_code">
                    <form action="dashboard.php" method="POST" id="search_form">
                        <label for="searchcode">Code:</label>
                        <input id="searchcode" class="main-input" name="searchcode" type="text" autocomplete="off"
                               autofocus required title="Search" value="">
                    </form>
                </div>

            <?php
            if ($new_order=="" and $searchcode!="" AND $search_message=="" ) {
                ?>

                <p class="success_message">Поръчка номер <?=$searchcode?></p>

                <?php
            }
            else
            {
            ?>


                <p class="success_message"><?=$search_message?></p>

                <?php
            }
            ?>


            <?php
            if ($error_message!="")
            {
             echo("<p class=\"baseText2red\">$error_message</p>");
            }
            ?>



            <div id="main_ajax_search">
                <table id="search_table" class="display" cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th></th>
                        <th><?=$lang[69]?></th>
                        <th><?=$lang[29]?></th>
                        <th><?=$lang[30]?></th>
                        <th><?=$lang[74]?></th>
                        <th><?=$lang[33]?></th>
                        <th><?=$lang[75]?></th>
                    </tr>
                    </thead>

                </table>
            </div>

            <div id="date_input">
                <form action="dashboard.php" method="post">
                    <div  class="date_input_div"> От дата: <input type="text" id="datepicker">
                            <input type="hidden" id="first_date_hide" name="from_date" value="">
                    </div>

                    <div class="date_input_div"> До дата: <input type="text" id="datepicker1">
                            <input type="hidden" id="second_date_hide"  name="to_date" value="">
                    </div>

                    <div><button type="submit" class="btn btn-success btn_date_input">Търси</button></div>
                </form>
            </div>

          <div id="tabs" class="equipment">

              <ul>
                  <li><a href="#tabs-1"><?=$lang[2]?></a></li>
                  <li><a href="#tabs-2"><?=$lang[3]?></a></li>
                  <li><a href="#tabs-3"><?=$lang[4]?></a></li>
                  <li><a href="#tabs-4"><?=$lang[5]?></a></li>
                  <li><a href="#tabs-5"><?=$lang[7]?></a></li>
                  <li><a href="#tabs-6"><?=$lang[8]?></a></li>
              </ul>


              <!-- tabs for ski -->
              <!-- DataTable script for ski-->
              <script>
                  <?php
                  //TODO Автоматите за всеки чифт ски да се направят връзка към страницата с автомати

                  ?>
                  function format ( d ) {
                      if (d["no-use"]==1) {
                          d["no-use"]="<?=$lang[38]?>";
                      }
                      else {
                          d["no-use"]="<?=$lang[39]?>";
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
                          '<td>'+d["no-use"]+'</td>'+
                          '</tr>'+
                          '</table>';
                  }

                  /* Custom filtering function which will search data in column four between two values */
                  $.fn.dataTable.ext.search.push(
                      function( settings, data, dataIndex ) {
                          var min = parseInt( $('#min').val(), 10 );
                          var max = parseInt( $('#max').val(), 10 );
                          var age = parseFloat( data[3] ) || 0; // use data for the age column

                          if ( ( isNaN( min ) && isNaN( max ) ) ||
                              ( isNaN( min ) && age <= max ) ||
                              ( min <= age   && isNaN( max ) ) ||
                              ( min <= age   && age <= max ) )
                          {
                              return true;
                          }
                          return false;
                      }
                  );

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
                                  "render": function () {return '<i class="fa fa-plus-square" aria-hidden="true" title="<?=$lang[35]?>"></i>';},
                                  "width":"15px"
                              },
                              { "data": "number" },
                              { "data": "brand_autocomplete" },
                              { "data": "lengths" },
                              { "data": "price_value" },
                              { "data": "gender_name" },
                              { "data": "type_name"},
                              { "data": "image_html"},
                              {
                                  "className":      'order-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="fas fa-check" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              {
                                  "className":      'packet-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<span title="<?=$lang[56]?>" data="" >P</span>';},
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

                      $('#example tbody').on('click', 'td.order-control', function () {

                          //here code for add to basket
                          var temp_id = table.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];




                      } );

                      $('#example tbody').on('click', 'td.packet-control', function () {


                          //here code for add to packet

                          var temp_id = table.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];





                      } );

                      // Event listener to the two range filtering inputs to redraw on input
                      $('#min, #max').keyup( function() {
                          table.draw();
                      } );

                  } );
              </script>
              <div id="tabs-1" class="tabs">


                  <div class="tabs_div">

                   <div id="filter_block">
                     <div class="filter_block_row">
                              <label>Min cm. </label>
                              <input type="text" id="min" name="min">
                     </div>

                      <div class="filter_block_row">
                              <label>Max cm. </label>
                              <input type="text" id="max" name="max">
                      </div>
                    </div>

                      <table id="example" class="display" cellspacing="0" width="100%">
                          <thead>
                          <tr>
                              <th></th>
                              <th><?=$lang[29]?></th>
                              <th><?=$lang[30]?></th>
                              <th><?=$lang[57]?></th>
                              <th><?=$lang[58]?></th>
                              <th><i class="fa fa-venus f_bold" aria-hidden="true"></i><i class="fa fa-mars f_bold" aria-hidden="true"></i></th>
                              <th><?=$lang[32]?></th>
                              <th><?=$lang[33]?></th>
                              <th></th>
                              <th></th>
                          </tr>
                          </thead>
                          <tfoot>
                          <tr>
                              <th></th>
                              <th><?=$lang[29]?></th>
                              <th><?=$lang[30]?></th>
                              <th><?=$lang[57]?></th>
                              <th><?=$lang[58]?></th>
                              <th><i class="fa fa-venus f_bold" aria-hidden="true"></i><i class="fa fa-mars f_bold" aria-hidden="true"></i></th>
                              <th><?=$lang[32]?></th>
                              <th><?=$lang[33]?></th>
                              <th></th>
                              <th></th>
                          </tr>
                          </tfoot>
                      </table>
                  </div>




              </div>



              <!-- tabs for snowboards for snowboards-->
             <?php
              //Get all snowboards
              $result_snowboards = $ski->getSnowboards();

              $json_str_snowboards=json_encode($result_snowboards);

              $json_str_snowboards=str_replace("null","\"\"", $json_str_snowboards);  //за да не показваме null на клиента, го заменяме с ""
              ?>
              <!-- datatables scripts for snowboards-->
              <script>
                  <?php
                  //TODO Автоматите за всеки сноуборд да се направят връзка към страницата с автомати
                  //TODO Ако дадени автомати вече са заети да не могат да се ползват за друг сноуборд
                  ?>
                  function format_snowboards ( d ) {
                      if (d["no-use"]==1) {
                          use="<?=$lang[38]?>";
                      }
                      else {
                          use="<?=$lang[39]?>";
                      }


                      // `d` is the original data object for the row
                      return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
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
                          '<td>'+d['camber_name']+'</td>'+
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


                  var dataSetSnowboard= <?=$json_str_snowboards?>;

                  /* Custom filtering function which will search data in column four between two values */
                  $.fn.dataTable.ext.search.push(
                      function( settings, data, dataIndex ) {
                          var min = parseInt( $('#min_snowboard').val(), 10 );
                          var max = parseInt( $('#max_snowboard').val(), 10 );
                          var age = parseFloat( data[4] ) || 0; // use data for the age column

                          if ( ( isNaN( min ) && isNaN( max ) ) ||
                              ( isNaN( min ) && age <= max ) ||
                              ( min <= age   && isNaN( max ) ) ||
                              ( min <= age   && age <= max ) )
                          {
                              return true;
                          }
                          return false;
                      }
                  );

                  $(document).ready(function() {

                      var table = $('#example_snowboard').DataTable( {

                          data: dataSetSnowboard,
                          "columns": [
                              {
                                  "className":      'details-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="far fa-plus-square" aria-hidden="true" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              { "data": "number" },
                              { "data": "brand_autocomplete" },
                              { "data": "price_value" },
                              { "data": "lengths" },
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
                                  "className":      'order-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="fas fa-check" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              {
                                  "className":      'packet-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<span title="<?=$lang[56]?>" data="" >P</span>';},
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
                      $('#example_snowboard').on('click', 'td.details-control', function () {
                          var tr = $(this).closest('tr');
                          var row = table.row( tr );
                          var tdi = tr.find(".fa-w-14");



                          if ( row.child.isShown() ) {
                              // This row is already open - close it
                              row.child.hide();
                              tr.removeClass('shown');
                              tdi.first().removeClass('fa-minus-square');
                              tdi.first().addClass('fa-plus-square');
                          }
                          else {
                              // Open this row
                              row.child( format_snowboards(row.data()) ).show();
                              tr.addClass('shown');
                              tdi.first().removeClass('fa-plus-square');
                              tdi.first().addClass('fa-minus-square');
                          }
                      } );

                      $('#example_snowboard tbody').on('click', 'td.order-control', function () {

                          //here code for add to basket
                          var temp_id = table.row( this ).id();


                          var number = dataSet['temp_id']['number'];
                          console.log(number);

                          var brand =  dataSet['temp_id']['brand_autocomplete'];
                          console.log(brand);

                          var image_html =  dataSet['temp_id']['image_html'];
                          console.log(image_html);



                      } );

                      $('#example_snowboard tbody').on('click', 'td.packet-control', function () {


                          //here code for add to packet

                          var temp_id = table.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];





                          //console.log(dataSet['array_id']);


                      } );

                      // Event listener to the two range filtering inputs to redraw on input
                      $('#min_snowboard, #max_snowboard').keyup( function() {
                          table.draw();
                      } );



                  } );
              </script>
              <div id="tabs-2" class="tabs">

                  <div class="tabs_div">
                  <div id="filter_block">
                      <div class="filter_block_row">
                          <label>Min cm. </label>
                          <input type="text" id="min_snowboard" name="min_snowboard">
                      </div>

                      <div class="filter_block_row">
                          <label>Max cm. </label>
                          <input type="text" id="max_snowboard" name="max_snowboard">
                      </div>
                  </div>

                  <table id="example_snowboard" class="display" cellspacing="0" width="100%">
                      <thead>
                      <tr>
                          <th></th>
                          <th><?=$lang[29]?></th>
                          <th><?=$lang[30]?></th>
                          <th><?=$lang[58]?></th>
                          <th><?=$lang[15]?></th>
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
                          <th><?=$lang[58]?></th>
                          <th><?=$lang[15]?></th>
                          <th><?=$lang[32]?></th>
                          <th><?=$lang[33]?></th>
                          <th></th>
                          <th></th>
                          <th></th>
                          <th></th>
                      </tr>
                      </tfoot>
                  </table>
                  </div>
              </div>




              <!-- tabs for boots -->
              <!-- DataTable script for boots-->
              <script>

                  <?php
                  //Get all boots
                  $result1 = $ski->getBoots();

                  $json_str1=json_encode($result1);

                  $json_str1=str_replace("null","\"\"", $json_str1);  //за да не показваме null на клиента, го заменяме с ""
                  ?>
                  function format1 ( d ) {
                      if (d["no-use"]==1) {
                          d["no-use"]="<?=$lang[38]?>";
                      }
                      else {
                          d["no-use"]="<?=$lang[39]?>";
                      }

                      if (d["price_name"]=="") {
                          t= "";
                      }
                      else {
                          t=d.price_name+' ('+d.price_value+' <?=$_SESSION['currency']?>)';
                      }

                      // `d` is the original data object for the row
                      return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                          '<tr>'+
                          '<td><?=$lang[12]?>:</td>'+
                          '<td>'+d.gender_name+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[59]?>:</td>'+
                          '<td>'+d.size_euro+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[60]?>:</td>'+
                          '<td>'+d.size_mondo+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[61]?>:</td>'+
                          '<td>'+d.size_uk+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[62]?>:</td>'+
                          '<td>'+d.size_us+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[63]?>:</td>'+
                          '<td>'+d.flex+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[64]?>:</td>'+
                          '<td>'+d.last+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[13]?>:</td>'+
                          '<td>'+t+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[54]?>:</td>'+
                          '<td>'+d.where_in_depot_autocomplete+'</td>'+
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
                          '<td>'+d["no-use"]+'</td>'+
                          '</tr>'+
                          '</table>';
                  }

                  /* Custom filtering function which will search data in column four between two values */
                  $.fn.dataTable.ext.search.push(
                      function( settings, data, dataIndex ) {
                          var min = parseInt( $('#min1').val(), 10 );
                          var max = parseInt( $('#max1').val(), 10 );
                          var age = parseFloat( data[4] ) || 0; // use data for the age column


                          if ( ( isNaN( min ) && isNaN( max ) ) ||
                              ( isNaN( min ) && age <= max ) ||
                              ( min <= age   && isNaN( max ) ) ||
                              ( min <= age   && age <= max ) )
                          {
                              return true;
                          }
                          return false;
                      }
                  );

                  var dataSet1= <?=$json_str1?>;

                  $(document).ready(function() {

                      var table1 = $('#example1').DataTable( {

                          data: dataSet1,
                          "columns": [
                              {
                                  "className":      'details-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="far fa-plus-square"  title="<?=$lang[35]?>"></i>';},
                                  "width":"15px"
                              },
                              { "data": "number" },
                              { "data": "brand_autocomplete" },
                              { "data": "gender_name" },
                              { "data": "size_euro"},
                              { "data": "type_name" },
                              { "data": "image_html"},
                              {
                                  "className":      'order-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="fas fa-check" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              {
                                  "className":      'packet-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<span title="<?=$lang[56]?>" data="" >P</span>';},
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
                          }

                      } );





                      // Add event listener for opening and closing details
                      $('#example1 tbody').on('click', 'td.details-control', function () {
                          var tr = $(this).closest('tr');
                          var row = table1.row( tr );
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
                              row.child( format1(row.data()) ).show();
                              tr.addClass('shown');
                              tdi.first().removeClass('fa-plus-square');
                              tdi.first().addClass('fa-minus-square');
                          }
                      } );

                      $('#example1 tbody').on('click', 'td.order-control', function () {
                          //here code for add to basket
                          var temp_id = table1.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];



                      } );

                      $('#example1 tbody').on('click', 'td.packet-control', function () {


                          //here code for add to packet
                          var temp_id = table1.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];



                      } );

                      // Event listener to the two range filtering inputs to redraw on input
                      $('#min1, #max1').keyup( function() {
                          table1.draw();
                      } );

                  } );
              </script>
              <div id="tabs-3" class="tabs">

                  <div class="tabs_div">

                      <div id="filter_block">
                          <div class="filter_block_row">
                              <label>Min size </label>
                              <input type="text" id="min1" name="min1">
                          </div>
                                   <?php
                                   //TODO Дасе преведат Min size Max size, Max cm, Max cm
                                   ?>
                          <div class="filter_block_row">
                              <label>Max size </label>
                              <input type="text" id="max1" name="max1">
                          </div>
                      </div>

                  <table id="example1" class="display" cellspacing="0" width="100%">
                      <thead>
                      <tr>
                          <th></th>
                          <th><?=$lang[29]?></th>
                          <th><?=$lang[30]?></th>
                          <th><i class="fa fa-venus f_bold" aria-hidden="true"></i><i class="fa fa-mars f_bold" aria-hidden="true"></i></th>
                          <th><?=$lang[65]?></th>
                          <th><?=$lang[32]?></th>
                          <th><?=$lang[33]?></th>
                          <th></th>
                          <th></th>
                      </tr>
                      </thead>
                      <tfoot>
                      <tr>
                          <th></th>
                          <th><?=$lang[29]?></th>
                          <th><?=$lang[30]?></th>
                          <th><i class="fa fa-venus f_bold" aria-hidden="true"></i><i class="fa fa-mars f_bold" aria-hidden="true"></i></th>
                          <th><?=$lang[65]?></th>
                          <th><?=$lang[32]?></th>
                          <th><?=$lang[33]?></th>
                          <th></th>
                          <th></th>
                      </tr>
                      </tfoot>
                  </table>

                  </div>

              </div>





              <!-- tabs for poles -->
              <?php

              //Get all poles
              $result_poles = $ski->getPoles();

              $json_str_poles=json_encode($result_poles);

              $json_str_poles=str_replace("null","\"\"", $json_str_poles);  //за да не показваме null на клиента, го заменяме с ""
              ?>
              <!-- DataTable script for poles-->
              <script>

                  /* Custom filtering function which will search data in column four between two values */
                  $.fn.dataTable.ext.search.push(
                      function( settings, data, dataIndex ) {
                          var min = parseInt( $('#min1_poles').val(), 10 );
                          var max = parseInt( $('#max1_poles').val(), 10 );
                          var age = parseFloat( data[3] ) || 0; // use data for the age column


                          if ( ( isNaN( min ) && isNaN( max ) ) ||
                              ( isNaN( min ) && age <= max ) ||
                              ( min <= age   && isNaN( max ) ) ||
                              ( min <= age   && age <= max ) )
                          {
                              return true;
                          }
                          return false;
                      }
                  );

                  function format_poles ( d ) {
                      if (d["no-use"]==1) {
                          use="<?=$lang[38]?>";
                      }
                      else {
                          use="<?=$lang[39]?>";
                      }


                      // `d` is the original data object for the row
                      return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                          '<tr>'+
                          '<td><?=$lang[13]?>:</td>'+
                          '<td>'+d.price_name+' ('+d.price_value+' <?=$_SESSION['currency']?>)</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[54]?>:</td>'+
                          '<td>'+d.where_in_depot_autocomplete+'</td>'+
                          '</tr>'+
                          '<tr>'+
                          '<td><?=$lang[15]?>:</td>'+
                          '<td>'+d.lengths+'</td>'+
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


                  var dataSet_poles= <?=$json_str_poles?>;

                  $(document).ready(function() {

                      var table_poles = $('#example_poles').DataTable( {

                          data: dataSet_poles,
                          "columns": [
                              {
                                  "className":      'details-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="far fa-plus-square" aria-hidden="true" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              { "data": "number" },
                              { "data": "brand_autocomplete" },
                              { "data": "lengths"},
                              { "data": "price_value"},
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
                                  "className":      'order-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="fas fa-check" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              {
                                  "className":      'packet-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<span title="<?=$lang[56]?>" data="" >P</span>';},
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
                      $('#example_poles tbody').on('click', 'td.details-control', function () {
                          var tr = $(this).closest('tr');
                          var row = table_poles.row( tr );
                          var tdi = tr.find(".fa-w-14");





                          if ( row.child.isShown() ) {
                              // This row is already open - close it
                              row.child.hide();
                              tr.removeClass('shown');
                              tdi.first().removeClass('fa-minus-square');
                              tdi.first().addClass('fa-plus-square');
                          }
                          else {
                              // Open this row
                              row.child( format_poles(row.data()) ).show();
                              tr.addClass('shown');
                              tdi.first().removeClass('fa-plus-square');
                              tdi.first().addClass('fa-minus-square');
                          }
                      } );

                      $('#example_poles tbody').on('click', 'td.order-control', function () {
                          //here code for add to basket
                          var temp_id = table_poles.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];



                      } );

                      $('#example_poles tbody').on('click', 'td.packet-control', function () {


                          //here code for add to packet
                          var temp_id = table_poles.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];



                      } );

                      // Event listener to the two range filtering inputs to redraw on input
                      $('#min1_poles, #max1_poles').keyup( function() {
                          table_poles.draw();
                      } );



                  } );
              </script>
              <div id="tabs-4" class="tabs">
                  <div class="tabs_div">
                  <div id="filter_block">
                      <div class="filter_block_row">
                          <label>Min size </label>
                          <input type="text" id="min1_poles" name="min1_poles">
                      </div>
                      <?php
                      //TODO Дасе преведат Min size Max size, Max cm, Max cm
                      ?>
                      <div class="filter_block_row">
                          <label>Max size </label>
                          <input type="text" id="max1_poles" name="max1_poles">
                      </div>
                  </div>


                  <table id="example_poles" class="display" cellspacing="0" width="100%">
                      <thead>
                      <tr>
                          <th></th>
                          <th><?=$lang[29]?></th>
                          <th><?=$lang[30]?></th>
                          <th><?=$lang[15]?></th>
                          <th><?=$lang[58]?></th>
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
                          <th><?=$lang[15]?></th>
                          <th><?=$lang[58]?></th>
                          <th><?=$lang[33]?></th>
                          <th></th>
                          <th></th>
                          <th></th>
                          <th></th>
                      </tr>
                      </tfoot>
                  </table>
                  </div>
              </div>





              <!-- tabs for helmets -->
              <!-- datatables scripts -->
              <?php
              //Get all helmets
              $result_helmet = $ski->getHelmet();

              $json_str_helmet=json_encode($result_helmet);

              $json_str_helmet=str_replace("null","\"\"", $json_str_helmet);  //за да не показваме null на клиента, го заменяме с ""

              ?>
              <script>
                  <?php
                  //TODО да се направи таблици с размерите на шлемовете
                  ?>
                  function format_helmet ( d ) {
                      if (d["no-use"]==1) {
                          use="<?=$lang[38]?>";
                      }
                      else {
                          use="<?=$lang[39]?>";
                      }


                      // `d` is the original data object for the row
                      return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                          '<tr>'+
                          '<td><?=$lang[58]?>:</td>'+
                          '<td>'+d.name_size+' (cm: '+d.name_cm+' inch: '+d.name_inch+')</td>'+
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


                  var dataSet_helmet= <?=$json_str_helmet?>;

                  $(document).ready(function() {

                      var table = $('#example_helmet').DataTable( {

                          data: dataSet_helmet,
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
                              { "data": "name_size"},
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
                                  "className":      'order-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="fas fa-check" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              {
                                  "className":      'packet-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<span title="<?=$lang[56]?>" data="" >P</span>';},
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
                      $('#example_helmet tbody').on('click', 'td.details-control', function () {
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
                              row.child( format_helmet(row.data()) ).show();
                              tr.addClass('shown');
                              tdi.first().removeClass('fa-plus-square');
                              tdi.first().addClass('fa-minus-square');
                          }
                      } );

                      $('#example_helmet tbody').on('click', 'td.order-control', function () {

                          //here code for add to basket
                          var temp_id = table.row( this ).id();


                          var number = dataSet['temp_id']['number'];
                          console.log(number);

                          var brand =  dataSet['temp_id']['brand_autocomplete'];
                          console.log(brand);

                          var image_html =  dataSet['temp_id']['image_html'];
                          console.log(image_html);



                      } );

                      $('#example_helmet tbody').on('click', 'td.packet-control', function () {


                          //here code for add to packet

                          var temp_id = table.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];





                          //console.log(dataSet['array_id']);


                      } );


                  } );
              </script>
              <div id="tabs-5" class="tabs">
                  <div class="tabs_div">
                  <table id="example_helmet" class="display" cellspacing="0" width="100%">
                      <thead>
                      <tr>
                          <th></th>
                          <th><?=$lang[29]?></th>
                          <th><?=$lang[30]?></th>
                          <th><?=$lang[31]?></th>
                          <th><?=$lang[58]?></th>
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
                          <th><?=$lang[58]?></th>
                          <th><?=$lang[33]?></th>
                          <th></th>
                          <th></th>
                          <th></th>
                          <th></th>
                      </tr>
                      </tfoot>
                  </table>
                  </div>
              </div>




              <!-- tabs for others -->
              <?php
              //Get all ski
              $result_others = $ski->getOthers(9);

              $json_str_others=json_encode($result_others);

              $json_str_others=str_replace("null","\"\"", $json_str_others);  //за да не показваме null на клиента, го заменяме с ""
              ?>
              <!-- datatables scripts -->
              <script>

                  function format_others ( d ) {
                      if (d["no-use"]==1) {
                          use="<?=$lang[38]?>";
                      }
                      else {
                          use="<?=$lang[39]?>";
                      }

                      var ln="";
                      var language="<?=$language?>"
                      switch(language) {
                          case 'en':
                              ln=d.name_en;
                              break;
                          case 'de':
                              ln=d.name_de;
                              break;
                          default:
                              ln=d.name;
                              break;
                      }




                      // `d` is the original data object for the row
                      return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                          '<tr>'+
                          '<td><?=$lang[58]?>:</td>'+
                          '<td>'+ln+'</td>'+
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


                  var dataSet_others= <?=$json_str_others?>;

                  $(document).ready(function() {

                      var ln="";
                      var language="<?=$language?>"
                      switch(language) {
                          case 'en':
                              ln=dataSet_others.name_en;
                              break;
                          case 'de':
                              ln=dataSet_others.name_de;
                              break;
                          default:
                              ln=dataSet_others.name;
                              break;
                      }

                      var table_others = $('#example_others').DataTable( {

                          data: dataSet_others,
                          "columns": [
                              {
                                  "className":      'details-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="far fa-plus-square" aria-hidden="true" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              { "data": "number" },
                              { "data": function (dataSet_others) { var language="<?=$language?>"; switch(language) { case 'en':ln=dataSet_others.name_en; break; case 'de': ln=dataSet_others.name_de; break; default: ln=dataSet_others.name;break;} return ln;}},
                              { "data": "brand_autocomplete" },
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
                                  "className":      'order-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<i class="fas fa-check" title="<?=$lang[36]?>"></i>';},
                                  "width":"15px"
                              },
                              {
                                  "className":      'packet-control',
                                  "orderable":      false,
                                  "data":           null,
                                  "defaultContent": '',
                                  "render": function () {return '<span title="<?=$lang[56]?>" data="" >P</span>';},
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
                      $('#example_others tbody').on('click', 'td.details-control', function () {
                          var tr = $(this).closest('tr');
                          var row = table_others.row( tr );
                          var tdi = tr.find(".fa-w-14");




                          if ( row.child.isShown() ) {
                              // This row is already open - close it
                              row.child.hide();
                              tr.removeClass('shown');
                              tdi.first().removeClass('fa-minus-square');
                              tdi.first().addClass('fa-plus-square');
                          }
                          else {
                              // Open this row
                              row.child( format_others(row.data()) ).show();
                              tr.addClass('shown');
                              tdi.first().removeClass('fa-plus-square');
                              tdi.first().addClass('fa-minus-square');
                          }
                      } );

                      $('#example_others tbody').on('click', 'td.order-control', function () {
                          //here code for add to basket
                          var temp_id = table_others.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];



                      } );

                      $('#example_others tbody').on('click', 'td.packet-control', function () {


                          //here code for add to packet
                          var temp_id = table_others.row( this ).id();


                          var number = dataSet['temp_id']['number'];


                          var brand =  dataSet['temp_id']['brand_autocomplete'];


                          var image_html =  dataSet['temp_id']['image_html'];



                      } );




                  } );
              </script>

              <div id="tabs-6" class="tabs">

                  <div class="tabs_div">
                  <table id="example_others" class="display" cellspacing="0" width="100%">
                      <thead>
                      <tr>
                          <th></th>
                          <th><?=$lang[29]?></th>
                          <th><?=$lang[58]?></th>
                          <th><?=$lang[30]?></th>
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
                          <th><?=$lang[58]?></th>
                          <th><?=$lang[30]?></th>
                          <th><?=$lang[33]?></th>
                          <th></th>
                          <th></th>
                          <th></th>
                          <th></th>
                      </tr>
                      </tfoot>
                  </table>
                  </div>

              </div>




          </div>

      </div>
        <!-- left-dashboard-layout -->



        <div class="right-dashboard-layout">
            <div class="packet_name_row text--center">
                <h3>Добави пакет</h3>

                <?php
                $result=$ski->getPricesByGoods(7);
                for ($i=0;$i<count($result['id']); $i++) {
                    ?>

                    <button type="button" class="button--package-select" price_value="<?=$result['price'][$i]?>" price_name="<?=$result['name'][$i]?>">
                        <?=$result['name'][$i]?> <?=$result['price'][$i]?> <?=$_SESSION['currency']?>
                    </button>

                    <?php
                }
                ?>



            </div>
            <div class="package_list_wrapper">


            </div>

            <div class="item_list_wrapper">


            </div>


            <div class="basic-form">
                <form method="POST" action="dashboard.php"  id="formOrder">

                    <?php
                    $from_date=$_POST['from_date'] ?? date('Y-m-d');
                    $to_date=$_POST['to_date'] ?? date('Y-m-d');
                    ?>

                    <input type="hidden" id="from_date" name="from_date" value="<?=$from_date?>">
                    <input type="hidden" id="to_date" name="to_date" value="<?=$to_date?>">
                    <input type="hidden" id="regular_price" name="regular_price" value="">
                    <input type="hidden" id="update_id" name="update_id" value="">
                    <div id="order_form_client_data">


                        <?php
                        if ( $correct_packet_number ) {
                            ?>
                            <div class="form-row" id="edit_number_div">
                                <label for="number">Номер</label>
                                <span id="edit_number"><?=$_POST['searchcode']?></span>  &nbsp;&nbsp; <span id="printer"> <i class="fas fa-print"></i> </span>
                            </div>

                            <div  id="print_text" style="display: none;">
                                <div id="printableArea">
                                <div style="width: 86%;
                                            border: 1px solid #ccc;
                                            padding: 10px; border-radius: 4px;">

                                    <div style="float: left;  border: 1px solid #000000; padding: 3px; margin: 4px; border-radius: 4px; font-size: 22px">
                                        <i class="fas fa-tree"></i>

                                    </div>

                                    <div id="bcTarget"></div>

                                    <div style="clear: both; font-size:13px;margin:10px auto 20px">
                                        <p>BoroInvest AD, Borovets</p>
                                        <p>phone: (0750) 31 433</p>
                                        <p>web: borotour.net</p>
                                    </div>

                                </div>
                                </div>
                                   <p><button id="print_button" onclick="printDiv('printableArea')"> Print </button></p>
                            </div>

                        <script>

                            $(function(){
                                $("#bcTarget").barcode("<?=$_POST['searchcode']?>", "code128", {barWidth:1, barHeight:30, fontSize: 15});



                            });

                        </script>


                            <?php

                        }
                        ?>

                        <div class="form-row clearfix">
                            <h4 class="pull-left">Total price : </h4>
                            <span class="pull-right total_order_value" data-value="0.00">0.00</span>
                        </div>
                        <div class="form-row">
                            <label for="real_price">Total</label>
                            <input type="text" id="real_price" name="real_price">
                        </div>

                        <div class="form-row">
                            <label for="person_first_name">Client first name</label>
                            <input type="text" id="person_first_name" name="person_first_name">
                        </div>
                        <div class="form-row">
                            <label for="person_last_name">Client last name</label>
                            <input type="text" id="person_last_name" name="person_last_name">
                        </div>
                        <div class="form-row">
                            <label for="person_id_num"> Client ID </label>
                            <input type="text" id="person_id_num" name="person_id_num">
                        </div>
                        <div class="form-row">
                            <label for="person_doc_number">Client document ID</label>
                            <input type="text" id="person_doc_number" name="person_doc_number">
                        </div>

                        <div class="form-row">
                            <label for="company">Organization</label>
                            <input type="text" id="company" name="company">
                        </div>

                        <div class="form-row">
                            <label for="company_id">Organization ID</label>
                            <input type="text" id="company_id" name="company_id">
                        </div>

                        <div class="form-row">
                            <label for="person_phone">Phone</label>
                            <input type="text" id="person_phone" name="person_phone">
                        </div>

                        <div class="form-row">
                            <label for="person_email">E-mail</label>
                            <input type="text" id="person_email" name="person_email">
                        </div>

                        <div class="form-row">
                            <label for="contract">Contract</label>
                            <input type="text" id="contract" name="contract">
                        </div>
                        <div class="form-row">
                            <label for="note">Description</label>
                            <textarea name="note" id="note" rows="3" cols="37">
                    </textarea>
                        </div>
                        <div class="form-row">

                            <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
                            <label for="">Снимка</label>
                            <input type="file" name="file[]" multiple="" size="3">
                        </div>
                        <?php
                        if ( !$correct_packet_number ) {
                            ?>
                            <div id="save-button">
                                <button class="btn btn-success" type="submit">Запиши</button>
                                <button class="btn btn-reset" type="reset">Изчисти</button>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </form>
            </div>
        </div>
        <!-- end of right-price-layout -->

    </div>


  </div>
  
  
  <div id="footer">
     <?php require_once"footer.php" ?>
  </div>

   
  </div>

    <script type="text/javascript" src="to_add.js"></script>

    <?php
    if ($json_form!="") {
        ?>
        <script>
            $(document).ready(function() {
                const json_string = '<?=$ietm_json?>';
                let json = JSON.parse(json_string);
                const json_form_string = '<?=$json_form?>';
                const json_form = JSON.parse(json_form_string);

                json.form = json_form;
                //console.log(json);
                generate_from_json(json);
            })
        </script>
        <?php
       }
      ?>

</body>
</html>