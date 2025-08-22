<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 1/9/2018
 * Time: 3:59 PM
 */

//
//
// File  save class reference to multiple types object.
// This class extend  DBfile
//
//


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



class DBfileExtend extends DBfile
{


// Save new file

// I М P O R T A N T ! ! !

//В SkiSystem управлението на файлове се извършва по следния начин
//Файловте се записват на файловата система , а мета информация за тях в таблицата file_objects
//В таблицата file_objects се записват повече от необходимите данни за даден  файл, тя е съобразена с бизнес логика, когато файловете се съхраняват в базата данни. за в бъдеще тези данни мога да се използват.
//За всеки обект трябва да се качва само по една снимка. След качването си снимките се записват във въшна на root директрията на сървъра. По тоз начин не могат да се достъпят през http
//При запис на снимката на сървъра се преименува името на файла , като името на файла е id на обекта .jpg. Кчават се само jpg и jpeg файлове
//за извличане на файла се използва специален php скрипт pic.php. За да се изпълни кода в него трябва да има валидна сесия.
// pic.php работи с две GET променливи id - номера а обекта от таблицата file_objects, който се явява и името на файла и GET проленливата l - дължината в байти
// Данните за двете GET променливи се взимат при select-a на всчики обекти в дадена страница след което се прави <img src=pic.php?id=1&1111 >
// Така скрипта pic.php има всчики необходими данни за извличане на дадена снимка, без да извършва търсене в базата данни - процеса е значително по-бърз в този случай
//Вторият параметър големината в байтове е необходим за да се изпрати php header  header('Content-Length: ' . $_GET[l]);
// Tака изпращането на снимка към сървъра става по бързо и може в два хттп пакета да се изпратят повече по-малки снимки
// Повече относно бързодейсвието за прочитането на снимката от сървъра и изпращане клъм клиента http://idiallo.com/blog/making-php-as-fast-as-nginx-or-apache
// За в бъдеще в зависимост от сървъра който се използва може да се ползва по-бърз начин за изпращане на снимка описан  в горния линк
//Ако за даден обект трябва да има повече от една снимка, то тогава тази логика няма да работи. Трябва в скрипта pic.php да се извършва търсене в базата данни процеса ще се забави, а в момента за всеки обект има само една снимка и нейното име e id-то от таблица file_objects

    public function saveFileDB ($id_object, $object_type,  $file_path) {


        try {

            $this->dataBaseObject->beginTransaction();

            // prepare
            // prepare the SQL statement

            // При запис на ОС на файла се дава ново име - уникално. -> translate to english -> By save file in filesystem , the file is saved with new unique name
            // За да се генерира новото име се използва двайсет символен случаен низ малки и големи латински букви.  -> translate to english -> New name is 30 latin (Capital and mini) symbol random string
            //$common = new Common();

            //find file extension
            //$ext  = end((explode(".", $this->FileName))); # extra () to prevent notice
            //$new_name= $common->str_makerand(20,20,true,0,0).".".$ext;

            //$new_name= $common->str_makerand(20,20,true,0,0);


            $stmt = $this->dataBaseObject->prepare("INSERT INTO $this->db_table 
    (															object_type,
                                                                object_id,
   																os_new_name,	
  																file_name,
  																file_type,
																file_size,
																upload_time																	
																	) 
   
    VALUES (											?,
    															?,
																	?,
																	?,
																	?,
																	?,
																	?																	
																	)");

            // bind the paramaters
            $stmt->bindParam(1, $object_type, PDO::PARAM_INT);
            $stmt->bindParam(2, $id_object, PDO::PARAM_INT);
            $stmt->bindParam(3, $this->FileName, PDO::PARAM_STR, 25);
            $stmt->bindParam(4, $this->FileName, PDO::PARAM_STR, 240);
            $stmt->bindParam(5, $this->FileType, PDO::PARAM_STR, 40);
            $stmt->bindParam(6, $this->FileSize, PDO::PARAM_STR, 12);
            $time = date('Y-m-d H:i:s');
            $stmt->bindParam(7, $time, PDO::PARAM_STR);

            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();

            $stmt = $this->dataBaseObject->prepare("UPDATE $this->db_table SET os_new_name = ? WHERE id =  $lastInsertId");
            $new_name=$lastInsertId.".jpg";
            $stmt->bindParam(1, $new_name, PDO::PARAM_STR);
            $stmt->execute();

            $this->dataBaseObject->commit();;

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

            $err=false;


        }

        catch(PDOException $e)
        {
            $this->rollback();
            $this->save_error_message="Database insert file data unsuccessful! Error:  $e->getMessage";
            $err=true;
            return false;
        }

        if (!$err) {
            try {
            //$path=constant("ContractFilePаth");
            $path = $file_path;
            $this->saveFile($path, $new_name);
            }
            catch (PDOException $e)
            {
                $this->save_error_message="The file is not saved on the filesystem! Error:  $e->getMessage";
                return false;
            }

        }
        return true;
    }


//Get file
    public function getFilesDBInfoByTypeAndId($type, $id)
    {
        $query="SELECT  id, file_name, file_type, file_size, os_new_name
  	FROM $this->db_table  WHERE object_type=? AND object_id=?";
        //echo ($query."<br />");
        $sql = $this->dataBaseObject->prepare($query);
        $sql->bindParam(1, $type, PDO::PARAM_INT);
        $sql->bindParam(2, $id, PDO::PARAM_INT);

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

    //Get picture id from table file_objects
    public function getPicID ($object_id, $type)
    {
        $query="SELECT  id  FROM `file_objects`  WHERE object_id=$object_id AND  object_type=$type";


        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();

        foreach ($stmt as $row) {
            $result_id = $row[0];
        }
        return ($result_id);
    }

//Delete file
    public function deleteFileNew($object_id, $type, $path ) //$path трябва да завърши с /
{
    $id=$this->getPicID ($object_id, $type);
    if ($id=="") return true;
    $os_name=$id.".jpg";
    $delete_path=$path.$os_name;

    try {
        $this->deleteFile ($delete_path);
       }
    catch(PDOException $e)
    {
        $this->save_error_message="Cannot delete file from OS:  $e->getMessage";
        return false;
    }

    try {
        $query = "DELETE  FROM $this->db_table  WHERE id=$id";
        $sql = $this->dataBaseObject->prepare($query);
        $sql->execute();
        //$errors = $sql->errorInfo();
        //var_dump($errors);
        return true;
    }

    catch(PDOException $e)
    {
        $this->save_error_message="Cannot delete file record from DB:  $e->getMessage";
        return false;
    }



}

}
?>