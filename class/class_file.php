<?php
// ver 1.0
// UPLOAD file check and save


class file 
{
	
	protected $FileName, $FileSize, $FileType, $FileTempName, $FileContent, $error, $control_error_message, $save_error_message, $content_error_message;


  
  function __construct($name, $i) // $name is the name of file input field of upload form
  {
    
    if ($i===false)
    {
    $this->FileName = $_FILES[$name]['name'];
    $this->FileSize = $_FILES[$name]['size'];
    $this->FileType = $_FILES[$name]['type'];
    $this->FileTempName = $_FILES[$name]['tmp_name'];
    $this->error=$_FILES[$name]['error'];
    }
    else
    {
    $this->FileName = $_FILES[$name]['name'][$i];
    $this->FileSize = $_FILES[$name]['size'][$i];
    $this->FileType = $_FILES[$name]['type'][$i];
    $this->FileTempName = $_FILES[$name]['tmp_name'][$i];
    $this->error=$_FILES[$name]['error'][$i];	
    }
    
  }
  
   
   function control($size, $type) 
   {

       $type=$type;
   if($this->error != UPLOAD_ERR_OK) 
   	{
 			$this->control_error_message.="<p>There was an error by upload of file $this->FileName.</p>\n";
	 	}
   
   if ($this->FileSize > $size and $size!='')  // If $size is 0 no size control
		{
			$this->control_error_message.="The file $this->FileName exceeds the upload file limit $size bytes!\n";
		}
	
	
 // type control
 	
 $number_elements=count($type);
 $temp= false;
 $types='';
 for ($i=0;$i<$number_elements;$i=$i+1) 
 {	
	
	if ($this->FileType==$type[$i])  // If $type is 0 no type control
		 {
			$temp=true;
		 }
		 if ($i==0) $types=$types."$type[$i]";
		 else $types=$types.", $type[$i]";           
 }
 
 if ($temp and $type!='')  // If $type is 0 no type control
 {
 	$this->control_error_message.="The file $this->FileName does not meet the eligible types - $types !\n";
 }
 
 //end of type control  
  
  if($this->control_error_message)
     {
     	   return false;
     }
     else
     {
     	  return true; 
     }	   
   }
   
   
   
   function getControlErrorMessage ()
   {
   	return $this->control_error_message;
   }

   
   
   
   function saveFile ($path,$new_name) // Here path must be ended with /
   {
   	
   	if (!$new_name){$new_name=$this->FileName;}
   	$path.=$new_name;
   	
   	if(!move_uploaded_file($this->FileTempName, $path)) 
   	{
 		$this->save_error_message="There was an error saving the file  $this->FileName on the server. </p>\n";
		return false;
		}
		else
		{
		return true;
		}
		
   }


   
   
   
   function getSaveErrorMessage ()
   {
   	return $this->save_error_message;
   }
   
   protected $delete_error_message;
   function deleteFile ($file) //$file is path to file
   {
   	
		if (!unlink($file))
		  {
		  $this->delete_error_message="<p>Грешка при изтриването на файла от съръвъра. </p>\n";
		  return false;
		  }
		else
		  {
		  return true;
		  }
   }
   
   function getDeleteErrorMessage ()
   {
   	return $this->delete_error_message;
   }
   
   
   function FileContent ()
   {
   	$fp = fopen($this->FileTempName, 'r');
	  $content = fread($fp, $this->FileSize);
	  $content = addslashes($content); 
	  fclose($fp);
	  if ($content)
	  {
	  	$this->FileContent=$content;
	  	return true;
	  }
	  
	  else
	  {
	  $this->content_error_message="<p>Файлът $this->FileName не се чете. </p>\n";
		return false;	
	  }
   }
   
   function getFileContent ()
   {
   	return $this->FileContent;
   }

   
   function getFileName ()
   {
   	return $this->FileName;
   }

   function getFileSize ()
   {
   	return $this->FileSize;
   }

 
    
   
   function getFileType ()
   {
   	return $this->FileType;
   }

     


   function __destruct()  // This is destructor and  it is explain soon as posible
   {
      //  print "Destroying \n";
   }
}


?>