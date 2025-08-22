<?php
// Този клас се използва за дневник на събитята в дадена ситема. Записват се избрани събития, които манупилират базата дании - INSERT, UPDATE, DELETE 
// Класа пази историята на тези събития , като SQL заявки
// Когато се използва, PDO prepare sql statement за да се извлече SQL се използва метода interpolateQuery(). Повече информация   http://stackoverflow.com/questions/210564/getting-raw-sql-query-string-from-pdo-prepared-statements
// За да работи горния метод винаги SQL заявките се правят в PDO формат, като за bind се използва символа "?", а не име.
// Класът работи с две таблици в базата данни:

/*
--
-- Table structure for table `history_sql`
--
-- Creation: Jan 21, 2015 at 08:47 AM
--

CREATE TABLE IF NOT EXISTS `history_sql` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id - уникален ключ',
  `object_type_id` int(11) NOT NULL COMMENT 'id-то на типа обект. Релация с таблицата history_sql_type',
  `object_id` int(11) NOT NULL COMMENT 'Релация с id-то към съответната таблица, която е засегнала тази заявка.',
  `inherit_id` int(11) DEFAULT NULL COMMENT 'id-то на основния обект, към която е тази заявка.',
  `sql` text NOT NULL COMMENT 'SQL заявката',
  `time` datetime NOT NULL COMMENT 'Времето на извършване на действието',
  `user` varchar(150) DEFAULT NULL COMMENT 'Потребител извършил действието. Дефоулт NULL',
  `ip_real` varchar(45) DEFAULT NULL COMMENT 'Реален IP  адрес. $_SERVER[''REMOTE_ADDR'']',
  `ip_private` varchar(45) DEFAULT NULL COMMENT 'Частен IP адрес. $_SERVER[''HTTP_X_FORWARDED_FOR'']',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COMMENT='История на действията в системата - SQL история.' AUTO_INCREMENT=5 ;
*/

/*
--
-- Table structure for table `history_sql_type`
--
-- Creation: Jan 20, 2015 at 11:47 PM
--

--
-- Table structure for table `history_sql_type`
--
-- Creation: Jan 20, 2015 at 11:47 PM
--

CREATE TABLE IF NOT EXISTS `history_sql_type` (
  `id` int(11) NOT NULL COMMENT 'id уникален ключ',
  `name` varchar(100) NOT NULL COMMENT 'име на обекта',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Tипове (имена) на обектите за таблица hisory_sql';

*/


/*
Методът simpleLog  прави елемнетарен дневник на извиканите страници - кой потребител, кога, от къде и коя страница е посетил.
Използва се долната таблица  history_log
--
-- Table structure for table `history_log`
--

CREATE TABLE `history_log` (
  `id` int(11) NOT NULL COMMENT 'Уникално id',
  `session_id` varchar(40) NOT NULL COMMENT 'Уникално id от сесията дадено от PHP',
  `user_name` varchar(60) NOT NULL COMMENT 'Реалното име на потребителя',
  `page` varchar(60) NOT NULL COMMENT 'Името на страницата (скрипта) от системата, която потребителя е посетил',
  `time` datetime NOT NULL COMMENT 'Времето за посещение на даден страница',
  `ip_real` varchar(45) DEFAULT NULL COMMENT 'Рвален ip адрес',
  `ip_private` varchar(45) DEFAULT NULL COMMENT 'Частен ip адрес зад прокси',
  `hostname` text NOT NULL COMMENT 'Хост името на ip_real, ако съществува'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Таблица за дневника на посещения за дадена страница';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `history_log`
--
ALTER TABLE `history_log`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `history_log`
--
ALTER TABLE `history_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Уникално id';
*/

class SQL_log_history 
{
	
	private $dataBaseObject;
	
	function __construct($db)
	{
		$this->dataBaseObject=$db;		        				
	}


 public function interpolateQuery($query, $params) {
    $keys = array();
    $values = $params;

    # build a regular expression for each parameter
    foreach ($params as $key => $value) {
        if (is_string($key)) {
            $keys[] = '/:'.$key.'/';
        } else {
            $keys[] = '/[?]/';
        }

        if (is_string($value))
            $values[$key] = "'" . $value . "'";

        if (is_array($value))
            $values[$key] = implode(',', $value);

        if (is_null($value))
            $values[$key] = 'NULL';
    }

    $query = preg_replace($keys, $values, $query, 1, $count);

    return $query;
}
 // Към 16.07.2016 не се използва
 // Този метод прави пълендневник на събитията за всички извършени действия - кой потребител кога какво действие е извършил _ Insert, Update, Delete
 // Този дневник дава пълната информация за историята на даден обект
 public function insertLog($object_type_id, $object_id, $inherit_id, $sql,  $time, $user, $ip_real,$ip_private)
 {
 	
 	try {
       
		// prepare 		
		// prepare the SQL statement 
		
		    
    $stmt = $this->dataBaseObject->prepare("INSERT INTO `history_sql` 
    (															`object_type_id`,
																	`object_id`,
																	`inherit_id`,
																	`sql`,
																	`time`,
																	`user`,
																	`ip_real`,
																	`ip_private`
																	) 
   
    VALUES (											?,
																	?,
																	?,
																	?,
																	?,
																	?,
																	?,
																	?,
																	?																
																	)");
																						
    // bind the paramaters 
    
    $time = date('Y-m-d H:i:s');
    $ip_real=$_SERVER['REMOTE_ADDR'];
    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];
   
    
    $stmt->bindParam(1, $object_type_id, PDO::PARAM_INT);
    $stmt->bindParam(2, $object_id, PDO::PARAM_INT);
   	$stmt->bindParam(3, $inherit_id, PDO::PARAM_INT);
    $stmt->bindParam(4, $sql, PDO::PARAM_STR);
    $stmt->bindParam(5, $time, PDO::PARAM_STR, 19);
    $stmt->bindParam(6, $user, PDO::PARAM_STR, 100);
    $stmt->bindParam(7, $ip_real, PDO::PARAM_STR, 45);
    $stmt->bindParam(8, $ip_private, PDO::PARAM_STR, 45);
    ;
    
    
   
    
    
    // execute the prepared statement
    $stmt->execute(); 
    //$pdo_query=$stmt->queryString;
    //$arg_list = func_get_args();
    //echo ($this->interpolateQuery($pdo_query, $arg_list)); 
    
    //$errors = $stmt->errorInfo(); 
	  //var_dump($errors);
    
   
     }
    
    catch(PDOException $e)
    {
    echo $e->getMessage();
    } 
 	
 }
 
 //Този метод прави опростен дневник на събитията - кой потребител, кога, коя страница от системата е посетил
 public function simpleLog ($session_id ,$user, $page)
 {
 	try {
       
		// prepare 		
		// prepare the SQL statement 
		
		$ip_real=$_SERVER['REMOTE_ADDR'];
		$ip_private = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];;
		$hostname=gethostbyaddr($ip_real);
		     
    $stmt = $this->dataBaseObject->prepare("INSERT INTO `history_log` 
    (															`session_id`,
																	`user`,
																	`page`,
																	`time`,
																	`ip_real`,
																	`ip_private`,
																	`hostname`																	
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
    
    $time = date('Y-m-d H:i:s');
    
    
    $stmt->bindParam(1, $session_id, PDO::PARAM_STR, 40);
    $stmt->bindParam(2, $user, PDO::PARAM_STR, 60);
   	$stmt->bindParam(3, $page, PDO::PARAM_STR, 60);
    $stmt->bindParam(4, $time, PDO::PARAM_STR, 19);
    $stmt->bindParam(5, $ip_real, PDO::PARAM_STR, 45);
    $stmt->bindParam(6, $ip_private, PDO::PARAM_STR, 45);
    $stmt->bindParam(7, $hostname, PDO::PARAM_STR);
   
       
    // execute the prepared statement
    $stmt->execute(); 
    //$pdo_query=$stmt->queryString;
    //$arg_list = func_get_args();
    //echo ($this->interpolateQuery($pdo_query, $arg_list)); 
    
    //$errors = $stmt->errorInfo(); 
	  //var_dump($errors);

      return($this->dataBaseObject->lastInsertId());
     }
    
    catch(PDOException $e)
    {
    echo $e->getMessage();
    } 
 }


    public function logDescription ($id_to_history_log ,$user_id, $log_decription_id, $parameters, $id_to_object=NULL)
    {
        try {

            // prepare
            // prepare the SQL statement



            $stmt = $this->dataBaseObject->prepare("INSERT INTO `system_log_description` 
    (															`id_to_history_log`,
																	`user_id`,
																	`log_description_id`,
																	`id_to_object`,
																	`parameters`																	
																	) 
   
    VALUES (											?,
																	?,
																	?,
																	?,
																	?															
																	)");

            // bind the paramaters

            $time = date('Y-m-d H:i:s');


            $stmt->bindParam(1, $id_to_history_log, PDO::PARAM_INT);
            $stmt->bindParam(2, $user_id, PDO::PARAM_INT);
            $stmt->bindParam(3, $log_decription_id, PDO::PARAM_INT);
            $stmt->bindParam(4, $id_to_object, PDO::PARAM_INT);
            $stmt->bindParam(5, $parameters, PDO::PARAM_STR, 250);

            // execute the prepared statement
            $stmt->execute();
            //$pdo_query=$stmt->queryString;
            //$arg_list = func_get_args();
            //echo ($this->interpolateQuery($pdo_query, $arg_list));

            //$errors = $stmt->errorInfo();
            //var_dump($errors);

            //return($stmt->lastInsertId());
        }

        catch(PDOException $e)
        {
            echo $e->getMessage();
        }
    }
}

?>