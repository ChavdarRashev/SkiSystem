<?php

class Common
{
	

// Get current url
public static function get_current_url($strip = true) {
    // filter function
    $filter = function($input, $strip) {
        $input = urldecode($input);
        $input = str_ireplace(array("\0", '%00', "\x0a", '%0a', "\x1a", '%1a'), '', $input);
        if ($strip) {
            $input = strip_tags($input);
        }
        $input = htmlentities($input, ENT_QUOTES, 'UTF-8'); // or whatever encoding you use...
        return trim($input);
    };

    $url = array();
    // set protocol
    $url['protocol'] = 'http://';
    if (isset($_SERVER['HTTPS']) && (strtolower($_SERVER['HTTPS']) === 'on' || $_SERVER['HTTPS'] == 1)) {
        $url['protocol'] = 'https://';
    } elseif (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) {
        $url['protocol'] = 'https://';
    }
    // set host
    $url['host'] = $_SERVER['HTTP_HOST'];
    // set request uri in a secure way
    $url['request_uri'] = $filter($_SERVER['REQUEST_URI'], $strip);
    return join('', $url);
}

//Get http or https protocol
public static function isSecure() {
  return
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || $_SERVER['SERVER_PORT'] == 443;
}


// method getTimestamp return time in milesecond.
public static function getTimestamp(){ 
    $seconds = microtime(true); // false = int, true = float 
    return round( ($seconds * 1000) ); 
} 

//This method return same UTF8 string but with first charactre in capital letter 

    public static function ucfirst_utf8(string $str): string
    {
        if ($str === '') return '';

        // Uppercase first Unicode character, keep the rest unchanged
        $first = mb_substr($str, 0, 1, 'UTF-8');
        $rest  = mb_substr($str, 1, null, 'UTF-8');

        return mb_strtoupper($first, 'UTF-8') . $rest;
    }
 
// method lowerCaseFirmName return name in lover casе witth first capital letter
public static function lowerCaseFirmName($name){ 
    $name=mb_strtolower($name, 'UTF-8');
    $name=Common::ucfirst_utf8($name);
    return $name; 
}

public function str_makerand ($minlength, $maxlength, $useupper, $usespecial, $usenumbers) 
{ 
/*  
Кода е взет от -  http://codewalkers.com/seecode/279.html

Author: Peter Mugane Kionga-Kamau 
http://www.pmkmedia.com 

Description: string str_makerand(int $minlength, int $maxlength, bool $useupper, bool $usespecial, bool $usenumbers)  
returns a randomly generated string of length between $minlength and $maxlength inclusively. 

Notes:  
- If $useupper is true uppercase characters will be used; if false they will be excluded. 
- If $usespecial is true special characters will be used; if false they will be excluded. 
- If $usenumbers is true numerical characters will be used; if false they will be excluded. 
- If $minlength is equal to $maxlength a string of length $maxlength will be returned. 
- Not all special characters are require_onced since they could cause parse errors with queries.  

Modify at will. 
*/ 
    $charset = "abcdefghijklmnopqrstuvwxyz"; 
    if ($useupper)   $charset .= "ABCDEFGHIJKLMNOPQRSTUVWXYZ"; 
    if ($usenumbers) $charset .= "0123456789"; 
    if ($usespecial) $charset .= "~@#$%^*()_+-={}|][";   // Note: using all special characters this reads: "~!@#$%^&*()_+`-={}|\\]?[\":;'><,./"; 
    if ($minlength > $maxlength) $length = mt_rand ($maxlength, $minlength); 
    else                         $length = mt_rand ($minlength, $maxlength); 
    for ($i=0; $i<$length; $i++) $key .= $charset[(mt_rand(0,(strlen($charset)-1)))]; 
    return $key; 
} 

//from PHP to JavaScript array
public static function retunJavaScriptArray ($arr, $javaScriptArrayName){
	for ($i=0; $i<count($arr); $i++)
	{
	 $javaScript.=$javaScriptArrayName."[$i] = '".$arr[$i]."';\n";
	}
	return $javaScript;
}

//Convert SQL date format YYYY-MM_DD to BG format DD.MM.YYYY
public static function convertTimeToBgFormat ($dateInput) {
$date = new DateTime($dateInput);
$format_date= $date->format('d.m.Y');
return $format_date;
}

//Convert BG date format DD.MM.YYYY to West format YYYY-MM_DD
public static function convertTimeToSQLFormat ($dateInput) {
$date = new DateTime($dateInput);
$format_date= $date->format('Y-m-d');
return $format_date;
}


//php pagination
public static function pagination ( $count, $targetpage, $adj, $p, $ItemPerPage)
{


	$tbl_name=$table_name;		//your table name
	// How many adjacent pages should be shown on each side?
	$adjacents = $adj;
	
	
  $total_pages=$count;
	
	/* Setup vars for query. */
	//$targetpage = "filename.php"; 	//your file name  (the name of this file)
	$limit = $ItemPerPage; 								//how many items to show per page
	$page = $p;
	if($page) 
		$start = ($page - 1) * $limit; 			//first item to display on this page
	else
		$start = 0;								//if no page var is given, set start to 0
	
	/* Get data. */
  //$sql = "SELECT column_name FROM $tbl_name LIMIT $start, $limit";
	//$result = mysql_query($sql);
	
	/* Setup page vars for display. */
	if ($page == 0) $page = 1;					//if no page var is given, default to 1.
	$prev = $page - 1;							//previous page is page - 1
	$next = $page + 1;							//next page is page + 1
	$lastpage = ceil($total_pages/$limit);		//lastpage is = total pages / items per page, rounded up.
	$lpm1 = $lastpage - 1;						//last page minus 1
	
	/* 
		Now we apply our rules and draw the pagination object. 
		We're actually saving the code to a variable in case we want to draw it more than once.
	*/
	$pagination = "";
	if($lastpage > 1)
	{	
		
		//previous button
		/*
		if ($page > 1) 
			$pagination.= "<a href=\"$targetpage/$prev\">? previous</a>";
		else
			$pagination.= "<span class=\"disabled\">? previous</span>";	
		*/
		
		//pages	
		if ($lastpage < 7 + ($adjacents * 2))	//not enough pages to bother breaking it up
		{	
			for ($counter = 1; $counter <= $lastpage; $counter++)
			{
				if ($counter == $page)
					$pagination.= "<li class=\"active\"><a href=\"#\">$counter</a></li>";
				else
					$pagination.= "<li><a href=\"$targetpage/$counter\">$counter</a></li>";					
			}
		}
		elseif($lastpage > 5 + ($adjacents * 2))	//enough pages to hide some
		{
			//close to beginning; only hide later pages
			if($page < 1 + ($adjacents * 2))		
			{
				for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++)
				{
					if ($counter == $page)
						$pagination.= "<li class=\"active\"><a href=\"#\">$counter</a></li>";
					else
						$pagination.= "<li><a href=\"$targetpage/$counter\">$counter</a></li>";					
				}
				$pagination.= "<li><a href=\"\">...</a></li>";
				$pagination.= "<li><a href=\"$targetpage/$lpm1\">$lpm1</a></li>";
				$pagination.= "<li><a href=\"$targetpage/$lastpage\">$lastpage</a></li>";		
			}
			//in middle; hide some front and some back
			elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
			{
				$pagination.= "<li><a href=\"$targetpage/1\">1</a></li>";
				$pagination.= "<li><a href=\"$targetpage/2\">2</a></li>";
				$pagination.= "<li><a href=\"\">...</a></li>";
				for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
				{
					if ($counter == $page)
						$pagination.= "<li class=\"active\"><a href=\"#\">$counter</a></li>";
					else
						$pagination.= "<li><a href=\"$targetpage/$counter\">$counter</a></li>";					
				}
				$pagination.= "<li><a href=\"\">...</a></li>";
				$pagination.= "<li><a href=\"$targetpage/$lpm1\">$lpm1</a></li>";
				$pagination.= "<li><a href=\"$targetpage/$lastpage\">$lastpage</a></li>";		
			}
			//close to end; only hide early pages
			else
			{
				$pagination.= "<li><a href=\"$targetpage/1\">1</a></li>";
				$pagination.= "<li><a href=\"$targetpage/2\">2</a></li>";
				$pagination.= "<li><a href=\"\">...</a></li>";
				for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)
				{
					if ($counter == $page)
						$pagination.= "<li class=\"active\"><a href=\"#\">$counter</a></li>";
					else
						$pagination.= "<li><a href=\"$targetpage/$counter\">$counter</a></li>";					
				}
			}
		}
		
		//next button
		/*
		if ($page < $counter - 1) 
			$pagination.= "<a href=\"$targetpage/$next\">next ?</a>";
		else
			$pagination.= "<span class=\"disabled\">next ?</span>";
		*/	
	}
	
	$r[start]=$start;
	$r[limit]=$limit;
  $r[pagination]=$pagination;

 return $r;
}	

// 
function tokenTruncate($string, $your_desired_width) {
  $parts = preg_split('/([\s\n\r]+)/', $string, null, PREG_SPLIT_DELIM_CAPTURE);
  $parts_count = count($parts);

  $length = 0;
  $last_part = 0;
  for (; $last_part < $parts_count; ++$last_part) {
    $length += strlen($parts[$last_part]);
    if ($length > $your_desired_width) { break; }
  }

  return implode(array_slice($parts, 0, $last_part));
}



// Send email
//Параметри нужни  за изпращане

//$from="Kanira.bg";

/*
$html="
<html>
		<body>
		   <p>Запитване от формата за контакти:</p>		
		   <p>Имена: $_POST[names]</p>
		   <p>Email: $_POST[email]</p>
			 <p>Телефон: $_POST[phone]</p>
			 <p>Запитване: $_POST[info]</p>
		</body>
		</html>
";
*/

// $subject="Knira.bg запитване от формата за контакти"; 

// $email - към кой е emaila за изпращане 
 
 public static function email_send ($from, $html, $subject, $email) {
		$time=date("Y-m-d G:i:s");
		// Send mail
		$semi_rand = md5(time()); 
		$mime_boundary = "==Multipart_Boundary_x{$semi_rand}x"; 
		
		$headers=
		    "From: $from <$from>\n" . 
		    "X-MailerScript: PHP Mailer script by Chavdar Rashev\n".
		    "MIME-Version: 1.0\n". 
				"Content-Type: multipart/alternative; boundary=\"$mime_boundary\"\n".		
				"This is a multi-part message in MIME format\n".
				"--$mime_boundary\n"
		;
		
		$msg=
		"Content-Type: text/plain; charset=\"utf-8\"\n". 
				"Content-Transfer-Encoding: 7bit\n".
		    "This is the text portion of the mixed message -Кирилица.\n".
				"--$mime_boundary\n".
				"Content-Type: text/html; charset=\"utf-8\"\n". 
				"Content-Transfer-Encoding: 7bit\n".		
				$html
				.
				"\n".
				"--$mime_boundary--"
		;	
		
		   
		$result=mail($email, $subject ,$msg,$headers);
		
		return $result;
		
		// End of mail send	
  }

    // Difference in days beetwen two dates $date2-$date1
    // Return integer
    public static function dateDifference ($date1, $date2)
    {
        $date1 = new DateTime($date1);
        $date2 = new DateTime($date2);
        $past_date_check=date_diff($date1,$date2)->format("%r%a");
        $result=(int)$past_date_check;
        return $result;
    }
}

?>