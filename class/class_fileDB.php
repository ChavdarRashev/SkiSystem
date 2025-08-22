<?php
// Need to include  class_file.php, common_class.php
// Children class  from class_file.php

// Database table for this class:
/*

--
-- Table structure for table `file_to_objects`
--

CREATE TABLE `file_to_objects` (
  `id` int(11) NOT NULL COMMENT 'id - Primari key',
  `object_type` smallint(6) NOT NULL COMMENT 'Type of object. This table store information of files from many types of objects',
  `object_id` int(11) NOT NULL COMMENT 'Relation to main object ',
  `os_new_name` varchar(20) NOT NULL COMMENT 'The new file name to be saved in the database',
  `file_name` varchar(240) NOT NULL COMMENT 'Name of the file',
  `file_type` varchar(40) NOT NULL COMMENT 'File type',
  `file_size` int(11) NOT NULL COMMENT 'The size of the file in bites',
  `upload_time` datetime NOT NULL COMMENT 'Time of UPLOAD'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='File to the objects.';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `file_to_objects`
--
ALTER TABLE `file_to_objects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `get_object_by_type` (`object_type`,`object_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `file_to_objects`
--
ALTER TABLE `file_to_objects`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id - Primari key';





*/


class DBfile extends file
{

    protected $dataBaseObject;
    protected $db_table;
	
	function __construct($db, $name, $i, $table)
	{
		$this->dataBaseObject=$db;
		parent::__construct($name, $i);
		$this->db_table=$table;		        				
	}
	
	
	//In use
    //-----------------------
	public function saveFileDB ($id_author, $file_path, $new_name) {
		
		
		try {
       
		// prepare 		
		// prepare the SQL statement 
		
		// При запис на ОС на файла се дава ново име - уникално. 
		// За да се генерира новото име се използва двайсет символен случаен низ малки и големи латински букви.
		$common = new Common();
		//find file extension
		$ext  = end((explode(".", $this->FileName))); # extra () to prevent notice
		//$new_name= $common->str_makerand(20,20,true,0,0).".".$ext;       // Използвано до 22.11.2016
		$new_name= $new_name.".".$ext;   //Името на снимката е уникално - както е и url на кирилица
		
    $stmt = $this->dataBaseObject->prepare("INSERT INTO $this->db_table 
    (															author_id,
   																os_new_name,	
  																file_name,
																	file_type,
																	file_size,
																	upload_time,
																	administrator_id
																	) 
   
    VALUES (											?,
    															?,
																	?,
																	?,
																	?,
																	now(),
																	?
																	)");
																						
    // bind the paramaters 
    $stmt->bindParam(1, $id_author, PDO::PARAM_INT);
    $stmt->bindParam(2, $new_name, PDO::PARAM_STR, 25);
    $stmt->bindParam(3, $this->FileName, PDO::PARAM_STR, 240);
   	$stmt->bindParam(4, $this->FileType, PDO::PARAM_STR, 40);
    $stmt->bindParam(5, $this->FileSize, PDO::PARAM_STR, 12);
    $stmt->bindParam(6, $_SESSION['id'], PDO::PARAM_INT);
       
    // execute the prepared statement
    $stmt->execute();
    $lastInsertId=$this->dataBaseObject->lastInsertId();
    
    //system log
    /*
    $pdo_query=$stmt->queryString;
    $arg_list = array($id_contract, $new_name, $this->FileName, $this->FileType, $this->FileSize);
        
    $history = new  SQL_log_history($this->dataBaseObject);
    $query = $history->interpolateQuery($pdo_query, $arg_list);
    
    $time = date('Y-m-d H:i:s');
    $ip_real=$_SERVER['REMOTE_ADDR'];
    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];    
    
    $history->insertLog (2, $lastInsertId, $id_contract, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
    */
    //end of system log
    
    
    //$path=constant("ContractFilePаth");
    $path=$file_path;
    $this->saveFile($path,$new_name);
    
    }
    
    catch(PDOException $e)
    {
    echo $e->getMessage();
    } 
	
	}
	
	
	
	
	//ИЗПОЛЗВА СЕ
	public function getAuthorPicFilesDBInfo($id)
  {
  	$query="SELECT  id, file_name, file_type, file_size, os_new_name
  	FROM $this->db_table  WHERE author_id=? ORDER BY ID DESC LIMIT 1";
  	 	 	//echo ($query."<br />");  	
  	 	 	$sql = $this->dataBaseObject->prepare($query);
  	 	 	$sql->bindParam(1, $id, PDO::PARAM_INT);      	 	 					
				$sql->execute(); 
     		//$errors = $sql->errorInfo(); 
				//var_dump($errors);				
			  
			 
				foreach ($sql as $row)
				        {	    				        
					        $arr[id]=$row[0];
					        $arr[file_name]=$row[1];
					        $arr[file_type]=$row[2];
					        $arr[file_size]=$row[3];
					        $arr[os_new_name]=$row[4];
					        $i++;
				        }	
				        //var_dump($arr[name]);			
			  return $arr;      //$arr is multidimesional array     
  }
  
  //ИЗПОЛЗВА СЕ
  public function deleteAuthorPIC($id, $path) //$path трябва да завърши с /
  {
  	
  	$arr=$this-> getFileOSNameAuthorPic($id);
  	
  	$len=count($arr[id]); 	
	  for ($i=0;$i<$len;$i++) 
	  {
	  	$delete_path=$path.$arr[os_new_name][$i];
	  	if ($this->deleteFile ($delete_path))
		  	{
		  		 $id=$arr[id][$i];
		  		 $query="DELETE  FROM $this->db_table  WHERE id=$id";
		  	 	 	
		  	 	 	$sql = $this->dataBaseObject->prepare($query);				
						$sql->execute(); 
		     		//$errors = $sql->errorInfo(); 
						//var_dump($errors);
						
						
						//system log
						/*
				    $pdo_query=$sql->queryString;
				    $arg_list = array($id);
				        
				    $history = new  SQL_log_history($this->dataBaseObject);
				    $query = $history->interpolateQuery($pdo_query, $arg_list);
				    
				    $time = date('Y-m-d H:i:s');
				    $ip_real=$_SERVER['REMOTE_ADDR'];
				    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];    
				    
				    $history->insertLog ($type, $id, $object_id, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
				    */
				    //end of system log
				    
				    
		  	}	
		  	else
		  	{
		  		return false; // Ако не може файлът да се изтрие физически от ОС
		  		
		  	}	
		  	
	  }
  	return true;	  
  }
  
  //ИЗПОЛЗВА СЕ
  private function getFileOSNameAuthorPic ($id)
  {
  	$query="SELECT id, os_new_name FROM author_photo  WHERE author_id=:id";
  	 	 	//echo ($query."<br />");  	
  	 	 	$sql = $this->dataBaseObject->prepare($query);
  	 	 	$sql->bindParam(':id', $id, PDO::PARAM_INT);      	 	 					
				$sql->execute(); 
     		//$errors = $sql->errorInfo(); 
				//var_dump($errors);				
			  
			  $i=0;
				foreach ($sql as $row)
				        {	    				        
					        $arr[id][$i]=$row[0];
					        $arr[os_new_name][$i]=$row[1];
					        $i++;
				        }	
				        //var_dump($arr[name]);			
			  return $arr;      //$arr is multidimesional array  
  }
	
	
	



	
	public function getFilesDBInfo($id)
  {
  	$query="SELECT  id, file_name, file_type, file_size, os_new_name
  	FROM $this->db_table  WHERE contract_id=:id";
  	 	 	//echo ($query."<br />");  	
  	 	 	$sql = $this->dataBaseObject->prepare($query);
  	 	 	$sql->bindParam(':id', $id, PDO::PARAM_INT);      	 	 					
				$sql->execute(); 
     		//$errors = $sql->errorInfo(); 
				//var_dump($errors);				
			  
			  $i=0;
				foreach ($sql as $row)
				        {	    				        
					        $arr[id][$i]=$row[0];
					        $arr[file_name][$i]=$row[1];
					        $arr[file_type][$i]=$row[2];
					        $arr[file_size][$i]=$row[3];
					        $arr[os_new_name][$i]=$row[4];
					        $i++;
				        }	
				        //var_dump($arr[name]);			
			  return $arr;      //$arr is multidimesional array     
  }
  
  public function getFileDBInfoByID($id)
  {
  	$query="SELECT   file_name, file_type, file_size, os_new_name
  	FROM $this->db_table  WHERE id=:id";
  	 	 	//echo ($query."<br />");  	
  	 	 	$sql = $this->dataBaseObject->prepare($query);
  	 	 	$sql->bindParam(':id', $id, PDO::PARAM_INT);      	 	 					
				$sql->execute(); 
     		//$errors = $sql->errorInfo(); 
				//var_dump($errors);				
			  
			  
				foreach ($sql as $row)
				        {	    				        
					        
					        $arr[file_name]=$row[0];
					        $arr[file_type]=$row[1];
					        $arr[file_size]=$row[2];
					        $arr[os_new_name]=$row[3];
					        
				        }	
				        //var_dump($arr[name]);			
			  return $arr;      //$arr is multidimesional array     
  }
  
  
  // Сваляне на файл. Този метод не поддържа resume. Повече относно resume http://stackoverflow.com/questions/157318/resumable-downloads-when-using-php-to-send-the-file/4451376#4451376 
  public function downloadFile ($type, $path, $fileRealName )  // $path - пътя с името на файла
  {
  	if (!file_exists($path)) {
      header("HTTP/1.1 404 Not Found");
      exit;
    }

  	
  	header("Content-Type: $type");
    header("Content-Length: " . filesize($path));
    header("Content-Disposition: attachment; filename=\"".$fileRealName."\"");
    readfile($path);
  }
  
  private function getFileOSName ($id)
  {
  	$query="SELECT   os_new_name
  	FROM $this->db_table  WHERE id=:id";
  	 	 	//echo ($query."<br />");  	
  	 	 	$sql = $this->dataBaseObject->prepare($query);
  	 	 	$sql->bindParam(':id', $id, PDO::PARAM_INT);      	 	 					
				$sql->execute(); 
     		//$errors = $sql->errorInfo(); 
				//var_dump($errors);				
			  
			  
				foreach ($sql as $row)
				        {	    				        
					        
					        $os_new_name=$row[0];
					        
				        }	
				        //var_dump($arr[name]);			
			  return $os_new_name;      //$arr is multidimesional array  
  }
  
  public function deleteFileDBandOS($id, $path, $object_id, $type) //$path трябва да завърши с /
  {
  	if ($type=="") $type=2; 
  	$os_name=$this->getFileOSName ($id);
  	$delete_path=$path.$os_name;
  	
  	if ($this->deleteFile ($delete_path))
  	{
  		 $query="DELETE  FROM $this->db_table  WHERE id=?";
  	 	 	
  	 	 	$sql = $this->dataBaseObject->prepare($query);
  	 	 	$sql->bindParam(1, $id, PDO::PARAM_INT);      	 	 					
				$sql->execute(); 
     		//$errors = $sql->errorInfo(); 
				//var_dump($errors);
				
				//system log
		    $pdo_query=$sql->queryString;
		    $arg_list = array($id);
		        
		    $history = new  SQL_log_history($this->dataBaseObject);
		    $query = $history->interpolateQuery($pdo_query, $arg_list);
		    
		    $time = date('Y-m-d H:i:s');
		    $ip_real=$_SERVER['REMOTE_ADDR'];
		    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];    
		    
		    $history->insertLog ($type, $id, $object_id, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
		    //end of system log
		    
		    return true;	
  	}
  	else
  	{
  		return false; // Ако не може файлът да се изтрие физически от ОС
  		
  	}
   
  }
  
  
 
   
}




?>