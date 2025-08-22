<html>

<head>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script type="text/javascript" src="jq-barcode.js"></script> 
<script src=" https://use.fontawesome.com/3cc5214a14.js"></script>


<script>

$(function(){
$("#bcTarget").barcode("1001016893", "code128", {barWidth:1, barHeight:30, fontSize: 11});     	
});

function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}

</script>

<style>
	html,
body {
  
}
</style>

</head>

<body>

<div id="printableArea">	
<div style="width: 160px;
    border: 1px solid #000000;
    padding: 3px 0px 3px 7px; border-radius: 4px;">

<div style="float: left;  border: 1px solid #000000; padding: 1px 2px; margin: 1px 0 0 0; border-radius: 4px; font-size: 19px">
	 <i class="fa fa-tree" aria-hidden="true"></i>
</div>	

<div id="bcTarget"></div>

<div style="clear: both; font-size:11px;">Pamporovo AD, Pamporovo</div>


</div>
</div>

<div style="margin: 30px 0 0 10px">
<button onclick="printDiv('printableArea')"> Print </button>
</div>

<div>
    <?php
    require_once "class/Ski.php";
    $number=Ski::buildItemNumber (56,3,57);

    echo($number);
    echo ("<br />");
    $data=Ski::getDataFromNumber($number);
    echo ("id=".$data[id]."; type=".$data[type]."; company=".$data[company])

    ?>
</div>

</body>

</html>