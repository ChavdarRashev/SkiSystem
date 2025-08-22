<?php
require_once"include.php";

//page lang settings

switch ($language) {
    case 'bg':
        $lang[0]="Ski rental software" ;
        $lang[1]="Потребителско име" ; 
        $lang[2]="Парола" ;
        $lang[3]="Вход" ;
        $lang[4]="'Неделя', 'Понеделник', 'Вторник', 'Сряда', 'Четвъртък', 'Петък', 'Събота'";  
        break;
    case 'de':
        $lang[0]="Ski rental software" ; 
        $lang[1]="Login" ; 
        $lang[2]="Passwort" ;
        $lang[3]="Einloggen" ; 
        $lang[4]="'Sontag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag'";   
        break;
    default:
       $lang[0]="Ski rental software" ; 
       $lang[1]="Login name" ; 
       $lang[2]="Password" ;
       $lang[3]="Enter" ; 
       $lang[4]="'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'";       
}

//end of page lang settings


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

</head>	

<body>
	<div id="container">
   <?php require_once"header.php" ?>
   
   
  <div id="body"> 
   
  <div id="login">	
	<div id="login_form">
		<div id="error_mess"> <?php if($_GET['e']=="err") echo ("Грешно потребителско име или парола."); ?> </div>
		  <form action="login.php" method="POST">
		  <ol id="ol">		   				  
			  <li><label for="f_user"><?=$lang[1];?>:</label><input id="f_user" maxlength="50" type="text" name="f_user" autocomplete="off" value="" title="<?=$lang[1];?>">			  	
			  </li>
			  
			 	<li id="second_li"><label for="passwordd"><?=$lang[2]?>:</label><input id="passwordd" value="" maxlength="60" type="password" name="password" title="<?=$lang[2];?>">
			  </li>
			  			   
			  <li><div id="third_li"><input type="submit" name="submit" value="<?=$lang[3]?>" style="font-weight: bold;"></div></li> 
			   
			   <div style="clear: both"></div>
		   </ol>
     </form>
     
    </div>
  </div>
     
  </div>
  
  
  <div id="footer">
     <?php require_once"footer.php" ?>
  </div>

   
  </div>
  
     
</body>
</html>