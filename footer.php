<?php
switch ($language) {
    case 'bg':
        $lang_foot[0]="от Толерант Информационни Технологии ЕООД";  
        break;
    case 'de':
        $lang_foot[0]="von Tolerant Information Technologies Ltd";   
        break;
    default:
       $lang_foot[0]="by Tolerant Information Technologies Ltd";       
}

?>
<div id="sub_footer">
	<img src="images/logo_short.png">  <?=$lang_foot[0]?>  &copy; 2015 - <?php echo date("Y"); ?>			
</div>