<?php
       
    if(!isset($_COOKIE['clientID'])) {      
      $clientCSS="set/css_set.php";
			} else {
			     $clientID = $_COOKIE['clientID'];
			     $clientCSS="set/css_set".$clientID.".php";
			}
			
    require_once($clientCSS);
    
    header("Content-type: text/css; charset: UTF-8");   
?>

html,
body {
   margin:0;
   padding:0;
   height:100%;
   background-color: <?=$background_color?>;
   font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol";
}
#container {
   min-height:100%;
   position:relative;
}
#header {
   background: <?=$header_background_color?>;
   min-height: 100px;
   overflow: auto;
   border-bottom: 1px solid #797979;
}
#body {
   padding:30px;
   padding-bottom:70px;   /* Height of the footer + height of padding */
   color: <?=$color?>;
}

#footer {
   position:absolute;
   bottom:0;
   width:100%;
   height:50px;   /* Height of the footer */
   border-top: 1px solid <?=$form_background_color_border?>;
   background-color: <?=$form_background_color?>;
   color: #484848;
}

h4 {margin: 0px 0px 30px 0;}


.spinner
{
position: fixed;
z-index: 1000;
left: 47%;
top: 130px;
display: none
}

.overlay {
position:fixed;
top:0;
bottom:0;
left:0;
right:0;
background-color:#fff;
opacity:0.6;
z-index:999;
display: none
}

/*
------------------------------------------------
header.php
------------------------------------------------
*/


#logo {
	margin: 20px 0 0 20px;
	float: left
}

#logo img {	
	border: 1px solid #cccccc;
	box-shadow: 10px 10px 3px #9e9b9b;
	max-width:100%;
	height:auto;
}

#time {
	float: right;
	margin: 15px 50px 0 0;;
}
#clock {
	font-size: 28px;
  border-bottom: 2px solid <?=$header_border_bottom?>;
  text-align: center;
    color: #383838;;
}
#date {
	padding: 5px 0px 5px 0px;
  color: #404040;
}

/*
------------------------------------------------
main-menu
------------------------------------------------
*/

.main-menu{
background-color: <?=$main_menu_color?>;
border-bottom:1px solid <?=$main_menu_border_bottom?>;
overflow: auto;
}

.main-menu ul {
list-style-type: none;
margin: 0;
padding: 0;
overflow: hidden;
}

.main-menu li {
float: left;
}

.main-menu li a, .dropbtn {
display: inline-block;
color: #484848;
text-align: center;
padding: 12px 18px;
text-decoration: none;
font-family: Verdana;
font-weight: 700;
font-size: 14px;
}

.main-menu li a:hover, .dropdown:hover .dropbtn {
background-color: <?=$main_menu_hover?>;
color: #ffffff;
}

.main-menu li.dropdown {
display: inline-block;
}

.main-menu .dropdown-content {
display: none;
position: absolute;
background-color: <?=$main_menu_color?>;
min-width: 160px;
box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
z-index: 1;
}

.main-menu .dropdown-content a {
color: #484848;
padding: 12px 16px;
text-decoration: none;
display: block;
text-align: left;
}

.main-menu .dropdown-content a:hover {background-color: <?=$main_menu_hover?>}

.main-menu .dropdown:hover .dropdown-content {
display: block;
}

/*
------------------------------------------------
footer.php
------------------------------------------------
*/


#sub_footer {
	margin: 15px 0px 0 20px;
	font-family: Arial,sans-serif;
	line-height: 2.5em;
	font-size: 12px;
	margin: 15px 0px 0 20px;
}
#sub_footer img {
	display: inline;
	float: left;
	margin: 0 15px 0 0;
}

a#profile_icon:before {
font-family: FontAwesome;
content: "\f013";
display: inline-block;
padding-right: 8px;
vertical-align: middle;
font-weight: 100;
font-size: 16px;
color: #212121;
}


a#exit_icon:before {
font-family: FontAwesome;
content: "\f011";
display: inline-block;
padding-right: 8px;
vertical-align: middle;
font-weight: 100;
font-size: 16px;
color: #b70606;
}

#exit_icon {
color: #b70606;
}


/*
------------------------------------------------
index.php
------------------------------------------------
*/

#login {
margin-top: 30px;
}

#login_form {
margin: 0px auto;	
width: 300px;
height: 200px;
border: 1px solid <?=$form_background_color_border?>;;
-moz-border-radius: 6px;
-webkit-border-radius: 6px;
-khtml-border-radius: 6px;
border-radius: 6px;
font-weight: bold;
background-color:<?=$form_background_color?>;;
}	

#ol{
padding: 0px;
}

#login_form li {
list-style-type: none;
width: 220px;
margin:15px auto 0 auto;
}

#login_form label {
text-align: left;
width: 110px;
float: left;
}
#login_form input {
width: 100px;
}

#third_li {
width:100px;
margin:25px auto;
}

#error_mess {
height: 20px;
margin: 15px auto 0 auto;
font-size: 14px;
font-weight: normal;
width: 240px;
color: red;
}

#error_mess2{
font-size: 14px;
font-weight: normal;
color: red;
margin: -10px 0 20px 0;
}

#login_button{
	font-weight: bold;
  height: 28px;
}

/*
------------------------------------------------
------------------------------------------------
Basic form element
------------------------------------------------
------------------------------------------------
*/

.basic-form {
margin: 0px;
padding: 20px;
border: 1px solid #cccccc;
-moz-border-radius: 6px;
-webkit-border-radius: 6px;
-khtml-border-radius: 6px;
border-radius: 6px;
background-color: #ecebeb;
}

.basic-form label {
text-align: left;
float: left;
font-size: 14px;
font-weight:400;
line-height: 24px;
}

.basic-form li {
list-style-type: none;
margin: 15px auto 0 auto;
}


.btn {
display: inline-block;
font-weight: 400;
text-align: center;
white-space: nowrap;
vertical-align: middle;
-webkit-user-select: none;
-moz-user-select: none;
-ms-user-select: none;
user-select: none;
border: 1px solid transparent;
padding: 4px 8px;
font-size: 16px;
line-height: 24px;
border-radius: 4px;
transition: background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}


.btn:focus,.btn:hover{text-decoration:none;}
.btn:focus{outline:0;box-shadow:0 0 0 .2rem rgba(0,123,255,.25);}
.btn:disabled{opacity:.65;}
.btn:not([disabled]):not(.disabled):active{background-image:none;}
.btn-success{color:#fff;background-color:#28a745;border-color:#28a745;}
.btn-success:hover{color:#fff;background-color:#218838;border-color:#1e7e34;}
.btn-success:focus{box-shadow:0 0 0 .2rem rgba(40,167,69,.5);}
.btn-success:disabled{background-color:#28a745;border-color:#28a745;}
.btn-success:not([disabled]):not(.disabled):active{color:#fff;background-color:#1e7e34;border-color:#1c7430;box-shadow:0 0 0 .2rem rgba(40,167,69,.5);}



.btn-reset{color:#000;background-color:#e0e0e0;border-color:#939393;margin: 0 0 0 40px;}
.btn-reset:hover{color:#000;background-color:#cccccc;border-color:#7e7e7e;}
.btn-reset:focus{box-shadow:0 0 0 .2rem rgba(123,123,123,.5);}
.btn-reset:disabled{background-color:#e0e0e0;border-color:#939393;}
.btn-reset:not([disabled]):not(.disabled):active{color:#fff;background-color:#7e7e7e;border-color:#676767;box-shadow:0 0 0 .2rem rgba(147,147,147,.5);}


.custom-ui-widget-warning {
background: #EBCCCC;
font-size: 1em;
border-radius: 4px;
}


.custom-ui-widget-header-warning {
background: #e86d6d;
font-size: 1em;
}
.custom-ui-dialog-title {
color: #fff;
}

.custom-ui-dialog-buttonpane {
background: #EBCCCC;
}

.tabs{
overflow: auto;
padding-bottom: 200px;
}


/*
------------------------------------------------
change password.php
------------------------------------------------
*/

.change_pass_title{
font-size: 20px;
margin: 0 0 30px 10px;
}


.form1 {
width: 600px;
}
.form1 label{
width: 150px;
}

.form1 input {
width: 150px;
padding-right: 25px;
}

.form1 button{
margin: 20px 0 0 150px;
}

#cp-form {
margin: 0px 0px 60px 0px;
}

.main-input{
padding: 4px 8px;
font-size: 14px;
line-height: 18px;
border-radius: 4px;
background-color: #fff;
background-image: none;
background-clip: padding-box;
border: 1px solid #ced4da;
transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s
}


.eye {
color: #0b7703;
margin: 0 0 0 -25px;
cursor: pointer;
}

.confirm_mess {margin: 0 0 0 20px;
color: #0b7703;
}

.form1 input[type="radio"] {
width: 20px;
}

.radio-button {
margin: 0 0 0 50px;
}

#language-form {
margin: 0 0 40px 0;
}



/*
------------------------------------------------
admin.php
------------------------------------------------
*/

#main-admin{
overflow: auto;
}

#tbl_left {
float: left;
margin: 30px 0 40px 20px;
}

#tbl_left table, #tbl_left tr, #tbl_left td {
border: 1px solid #cccccc;
border-collapse: collapse;
padding: 6px 14px;
text-align: center;
}

#tbl table, #tbl tr, #tbl td{
border: 1px solid #cccccc;
border-collapse: collapse;
padding: 6px 14px;
}

#tbl {
margin: 0 0 50px 0px;
}


#tbl_right {
float: left;
margin: 30px 0 40px 80px;
}

#tbl_right table, #tbl_right tr, #tbl_right td {
border: 1px solid #cccccc;
border-collapse: collapse;
padding: 6px 14px;
}

#tbl_in table, #tbl_in tr, #tbl_in td {
border: none;
border-collapse: collapse;
padding: 6px 14px;
}



.baseText1 {
font-family: verdana, arial, helvetica, sans-serif;
background-color: transparent;
color: #000000;
font-size: 12px;
font-weight: bold;
}

.baseText2 {
background-color: transparent;
color: #000000;
font-size: 14px;
}

.baseText3 {
background-color: transparent;
color: #000000;
font-size: 13px;
}

.permission-row{
line-height: 25px;
padding: 0px;
margin: 8px 0px 0px 0px;
}

.permission-row-second{
line-height: 22px;
padding: 0px 0px 0px 15px;
margin: 0px;
}

.baseText1red{
color: #cc0505;
}

.baseText2red{
color: #cc0505;
font-weight: bold;
font-size: 18px;
}

.baseText1Green{
color: #009933;
}

.pWarn{
line-height: 7px;
padding: 40px 0 0 20px;
}

.green-name{
color: green;
}

.baseText4 a:link {color:#B20606;text-decoration:none;font-weight: bold}      /* unvisited link and visited link*/
.baseText4 a:visited {color:#B20606;text-decoration:none;font-weight: bold }      /* unvisited link and visited link*/
.baseText4 a:hover {color:#B20606;text-decoration:underline;font-weight: bold}  /* mouse over link and selected link*/
.baseText4 a:active {color:#B20606;text-decoration:underline; font-weight: bold}  /* mouse over link and selected link*/

.baseText1 a:link {color:#5B64C7;text-decoration:none;font-weight: bold}      /* unvisited link and visited link*/
.baseText1 a:visited {color:#5B64C7;text-decoration:none;font-weight: bold }      /* unvisited link and visited link*/
.baseText1 a:hover {color:#5B64C7;text-decoration:underline;font-weight: bold}  /* mouse over link and selected link*/
.baseText1 a:active {color:#5B64C7;text-decoration:underline; font-weight: bold}  /* mouse over link and selected link*/

.baseText5 a:link {color:#138029;text-decoration:none;font-weight: bold}      /* unvisited link and visited link*/
.baseText5 a:visited {color:#138029;text-decoration:none;font-weight: bold }      /* unvisited link and visited link*/
.baseText5 a:hover {color:#138029;text-decoration:underline;font-weight: bold}  /* mouse over link and selected link*/
.baseText5 a:active {color:#138029;text-decoration:underline; font-weight: bold}  /* mouse over link and selected link*/

.baseText6 a:link {color:#e04314;text-decoration:none;font-weight: bold}      /* unvisited link and visited link*/
.baseText6 a:visited {color:#e04314;text-decoration:none;font-weight: bold }      /* unvisited link and visited link*/
.baseText6 a:hover {color:#e04314;text-decoration:underline;font-weight: bold}  /* mouse over link and selected link*/
.baseText6 a:active {color:#e04314;text-decoration:underline; font-weight: bold}  /* mouse over link and selected link*/


/*
------------------------------------------------
equipment.php
------------------------------------------------
*/

#search-code-edit{
width: 120px;
}

.equipment{
font-size: 14px;
}
.form-row {
margin: 0 0 15px 0;
}

.form-row input[type=text], .form-row input[type=number], .form-row select {
padding: 4px 8px;
line-height: 18px;
border-radius: 4px;
border: 1px solid #ced4da;
box-shadow: 1px 3px 4px #dfdddd;
-moz-box-shadow: 1px 3px 4px #dfdddd;
-webkit-box-shadow: 1px 3px 4px #dfdddd;
width: 262px;
-ms-box-sizing:content-box;
-moz-box-sizing:content-box;
-webkit-box-sizing:content-box;
box-sizing:content-box;
}

.form-row input[type=file] {
padding: 4px 8px;
line-height: 18px;
border-radius: 4px;
width: 262px;
-ms-box-sizing:content-box;
-moz-box-sizing:content-box;
-webkit-box-sizing:content-box;
box-sizing:content-box;
}

select,
select option {
color: #000000;
font-style: normal;
}

select:invalid,
select option[value=""] {
color: #888888;
font-style: italic
}

.form-row label {
width: 270px;
float: left;
}

#advanced-field-link, #advanced-field-link2, #advanced-field-link3, #advanced-field-link4, #advanced-field-link5, #advanced-field-link6, #advanced-field-link7, #advanced-field-link8{
color: #6972d2;
font-weight: 600;
cursor: pointer;
margin: 20px 0 30px 0;
}

#advanced-field, #advanced-field2, #advanced-field3, #advanced-field4, #advanced-field5, #advanced-field6, #advanced-field7, #advanced-field8{
display: none;
}

#description {
width: 274px;
}

#save-button{
margin: 0 0 0 40px
}


.image_container {
height: 100px;
width: 100px;
padding: 0px;
margin: 0px;
}

.image_container img{
max-height: 100px;
max-width: 100px;
border: 1px solid #cccccc;
}

.image_container{
position: relative;
}

.image_container img:hover{
position: absolute;
top:0px;
right: 0px;
max-width:350px;
max-height:350px;
display: block;
z-index:999;
}

td.details-control {
text-align:center;
color:forestgreen;
cursor: pointer;
}
tr.shown td.details-control {
text-align:center;
color:red;
}

td.edit-control {
text-align:center;
color:forestgreen;
cursor: pointer;
}

td.delete-control {
text-align:center;
color:red;
cursor: pointer;
}


#edit_number{
font-weight:600;
}

.row_no_use{
background-color: #bdbdbd !important;
}
.row_out_of_depot{
background-color: #fbdcdc !important;
}

#picture_div {
margin: 20px 10px;
height: 110px;
display: none;
}

#picture_place{
float: left;
}

#delete_picture_checkbox{
margin: 0 0 0 120px;
}

#filter_block1 {
margin: 15px 0 0 0;
float: right;
}

.filter_block_row1{
margin: 0 0 10px 0;
}

.filter_block_row1 input{
width: 30px;
}

.filter_block_row1 label{
width: 120px;
display:inline-block;
}

#printer{
cursor: pointer;
}



/*
------------------------------------------------
prices.php
------------------------------------------------
*/


.form2{
width: 470px;
}
.form2:after {
content: "";
display: table;
clear: both;
}

.left-price-layout{
float: left;
width: 868px;
padding-top: 40px;
padding-bottom: 40px;
}
.right-price-layout{
float: left;
padding-top: 40px;
padding-bottom: 180px;
margin: 0 0 0 50px;
width: 322px;
overflow: auto;
}

.left-price-layout-real{
float: left;
width: 520px;
padding-top: 40px;
padding-bottom: 40px;
}
.right-price-layout-real{
float: left;
padding-top: 40px;
padding-bottom: 180px;
margin: 0 0 0 50px;
width: 670px;
overflow: auto;
}


.row-price-sub1{
float:left;
width: 20px;
font-size: 18px;
color: red;
padding: 20px 20px 20px 20px;
}
.row-price-sub1 i{
cursor: pointer;
}

.row-price-sub2{
float:left;
width: 20px;
font-size: 18px;
color: green;
padding: 20px 20px 20px 0;

}
.row-price-sub2 i{
cursor: pointer;
}

.row-price-sub3{
float:left;
width: 100px;
text-overflow: ellipsis;
white-space: nowrap;
text-overflow: ellipsis;
white-space: nowrap;
overflow: hidden;
font-weight: 600;
padding: 20px;
}
.row-price-sub4{
float:left;
width: 120px;
color: green;
font-weight: 600;
padding: 20px;
}

.row-price-sub5{
float:left;
color: #444343;
padding: 20px;
width: 230px;
}

.row-price:after {
content: "";
display: table;
clear: both;
}

.edit-form{
display: none;
margin: 0 0 30px 0;
padding: 20px;
border-left: 1px solid #cccccc;
border-right: 1px solid #cccccc;
border-bottom: 1px solid #cccccc;
-moz-border-bottom-left-radius: 6px;
-moz-border-bottom-right-radius: 6px;
-webkit-border-bottom-left-radius: 6px;
-webkit-border-bottom-right-radius: 6px;
-khtml-border-bottom-left-radius: 6px;
-khtml-border-bottom-right-radius: 6px;
border-bottom-left-radius: 6px;
border-bottom-right-radius: 6px;
background-color: #ecebeb;
}

.edit-price{
border-left: 1px solid #cccccc;
border-right: 1px solid #cccccc;
border-top: 1px solid #cccccc;
-moz-border-top-left-radius: 6px;
-moz-border-top-right-radius: 6px;
-webkit-border-top-left-radius: 6px;
-webkit-border-top-right-radius: 6px;
-khtml-border-top-left-radius: 6px;
-khtml-border-top-right-radius: 6px;
border-top-left-radius: 6px;
border-top-right-radius: 6px;
background-color: #ecebeb;
}

.suggestion{
font-size: 14px;
box-shadow: 0 2px 4px rgba(0,0,0,0.25);
}


/*
------------------------------------------------
dashboard.php
------------------------------------------------
*/

#main_ajax_search{
margin: 20px 0 80px 0;
}
#date_input{
overflow: auto;
margin: 0 0 15px 0;
}

.date_input_div{
float:left;
width: 200px;
font-weight: 600;
}

#date_input input[type=text]{
padding: 4px 8px;
line-height: 18px;
border-radius: 4px;
border: 1px solid #ced4da;
box-shadow: 1px 3px 4px #dfdddd;
-moz-box-shadow: 1px 3px 4px #dfdddd;
-webkit-box-shadow: 1px 3px 4px #dfdddd;
width: 262px;
-ms-box-sizing: content-box;
-moz-box-sizing: content-box;
-webkit-box-sizing: content-box;
box-sizing: content-box;
width: 80px;
}

.btn_date_input{
line-height: 20px;
}

.select_input {
font-size: 16px;
padding: 3px 4px;
width: 180px;
border: 1px solid #ced4da;
box-shadow: 1px 3px 4px #dfdddd;
-moz-box-shadow: 1px 3px 4px #dfdddd;
-webkit-box-shadow: 1px 3px 4px #dfdddd;
-ms-box-sizing: content-box;
-moz-box-sizing: content-box;
-webkit-box-sizing: content-box;
box-sizing: content-box;
border-radius: 4px;
}

.tabs_div {
padding-top: 40px;
padding-bottom: 190px;
}

.row-control {
text-align:center;
}

.row-control span {
color: red;
}

#dashboard_container{
overflow: auto;
}

.left_dashboard_layout {
float: left;
width: 868px;
padding-bottom: 40px;
}

.right-dashboard-layout{
float: left;
padding-top: 40px;
padding-bottom: 180px;
margin: 0 0 0 50px;
width: 370px;
overflow: auto;
}

#search_code{
padding-bottom: 10px;
}
.packet-control {
text-align:center;
color:brown;
cursor: pointer;
font-weight: 700;
}


.order-control {
text-align:center;
color:#e68f75;
cursor: pointer;

}

.packet_name_box {
float: left;
border: 1px solid #cccccc;
padding: 10px 0px;
margin: 0 20px 20px 0;
-moz-border-radius: 6px;
-webkit-border-radius: 6px;
-khtml-border-radius: 6px;
border-radius: 6px;
font-weight: bold;
width: 130px;
text-align: center;
background-color: #5e995a;
color: #ffffff;
cursor: pointer;
}

.packet_name_row{
margin: 19px 0 20px 0;
overflow: auto;
}

.f_bold{
font-weight: 700;
}

#filter_block {
float: right;
}

.filter_block_row{
margin: 0 0 10px 0;
}

.filter_block_row input{
width: 60px;
}

.filter_block_row label{
width: 70px;
display:inline-block;
}


#order_form_client_data{
margin: 0px auto;
width: 280px;
}

.success_message{
font-size: 16px;
color: #299229;
font-weight: 600;
}