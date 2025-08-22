<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 12/19/2017
 * Time: 4:40 PM
 */
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ski rental software</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href='css.php' rel='stylesheet' type='text/css' />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src=" https://use.fontawesome.com/3cc5214a14.js"></script>

    <script>
        function startTime() {
            var today = new Date();
            var h = today.getHours();
            var m = today.getMinutes();
            var s = today.getSeconds();

            var day = today.getDate();
            var month = today.getMonth();
            var year = today.getFullYear();
            var dayNm = today.getDay();

            m = checkTime(m);
            s = checkTime(s);

            day = checkTime(day);
            month = month+1;
            month = checkTime(month);
            dayNm = dayName (dayNm);

            document.getElementById('clock').innerHTML = h + ":" + m + ":" + s;
            document.getElementById('date').innerHTML = dayNm + " &nbsp;&nbsp;" + day + "." + month + "." + year;
            var t = setTimeout(startTime, 500);
        }
        function checkTime(i) {
            if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
            return i;
        }
        function dayName (i) {
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return days[i];
        }


        $(function() {
            startTime();
        });


        function includeCSSFile( file_url ) {
            var cssFile = document.createElement('link');
            cssFile.setAttribute('type', "text/css" );
            cssFile.setAttribute('rel', "stylesheet" );
            cssFile.setAttribute('href', file_url );
            document.getElementsByTagName("head").item(0).appendChild(cssFile);

        }

    </script>
</head>

 <script>
     $(document).ready(function () {
         src = 'common_ajax.php';
         $("#brand-name").autocomplete({
             source: function (request, response) {
                 $.ajax({
                     url: src,
                     dataType: "json",
                     data: {
                         term: request.term,
                         db: 1
                     },
                     success: function (data) {
                         response(data);
                     }
                 });
             },
             minLength: 2,

             select: function (event, ui) {
                 var gt = ui.item.id;
                // var addr = ui.item.address;
                 //console.log(ui.item);
                 $("#brand").val(gt);
             },

         });
     })
 </script>

<body>
<div id="container">



    <div id="header">

        <div id="logo"><img src="images/logo.png"></div>
        <div id="time">
            <div id="clock"></div>
            <div id="date"></div>
        </div>

    </div>


    <nav class="main-menu">

        <ul>

            <li><a href="#home">Dashboard</a></li>


            <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">Equipment rental  </a>
                <div class="dropdown-content">
                    <a href="#">Equipment data domain</a>

                    <a href="#">Equipment price</a>

                    <a href="#">Equipment orders</a>


                </div>
            </li>


            <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">School </a>
                <div class="dropdown-content">
                    <a href="#">Ski instructors</a>

                    <a href="#">Calendar</a>

                    <a href="#">School prices</a>


                </div>
            </li>



            <li><a href="#home">Customer</a></li>

            <li><a href="#home">Reports</a></li>

            <li><a href="admin.php">User manegement</a></li>



            <li style="float:right"><a id="exit_icon" class="active" href="logout.php">Sign out</a></li>

            <li style="float:right"><a id="profile_icon" class="active" href="change_password.php">Profile</a></li>


        </ul>

    </nav>


    <div id="body">


        <div class="basic-form form1">
            <h3 class="change_pass_title"><span>Template form</span></h3>
        <form action="dashboard.php" method="POST"  name="search_form">


                    <label for="password1">Code:</label>
                    <input id="brand-name" class="main-input" name="brand-name" type="text"  autocomplete="off"  autofocus  required title="Search" value="">
                    <input  id="brand" name="brand" type="hidden" value="<?=$brand?>">
        </form>
        </div>



    </div>


    <div id="footer">
        <div id="sub_footer">
            <img src="images/logo_short.png">  by Tolerant Information Technologies Ltd  &copy; 2015 - 2017
        </div>  </div>


</div>


</body>
</html>
