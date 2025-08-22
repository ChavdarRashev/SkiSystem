<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 12/19/2017
 * Time: 5:42 PM
 */
class Ski
{
    protected $dataBaseObject;

    public $skiError = "";

    function __construct($db)
    {
        $this->dataBaseObject = $db;
    }

    /*build SkiSystem item number. Example 10100123  1- number of version, 01 - company number max 99 company, 001 - item types max 999 types, 23 - id ot items from this type*/
    public static function buildItemNumber($type, $id, $company_number)
    {

        $company_number=sprintf('%02d', $company_number);     //01 or 20
        $type=sprintf('%03d', $type);     //001 or 002 or 200
        $number="1".$company_number.$type.$id;
        return $number;
    }

    /*get data from SkiSystem number. Example 10100123  1- number of version, 01 - company number max 99 company, 001 - item types max 999 types, 23 - id ot items from this type*/
    public static function getDataFromNumber($number)
    {

        $data['company']=substr($number,1, 2);     //01 or 02
        $data['company'] = ltrim($data['company'], '0');

        $data['type'] = substr($number,3, 3);
        $data['type'] = ltrim($data['type'], '0');   //001 or 002 or 200

        $data['id'] = substr($number,6);


        return  $data;
    }

    /*Get names of db tables by code*/
    private function getTableName ($code)
    {
        switch ($code) {
            case 1:
                return("dom_ski_brands");
        break;
            case 2:
                return("dom_ski_ability");
        break;
            case 3:
                return("");
        break;
        }
    }
    /* Get all domains (nomenclatures) data */
    public function getDomainsData($search_str, $code)
    {
        $table=$this->getTableName ($code);
        $query="SELECT `id`, `name`  FROM $table  WHERE `name`  LIKE ? AND `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $t= "%".$search_str."%";
        $stmt->bindParam(1, $t, PDO::PARAM_STR);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }


    public function getSkiBrand()
    {
        $query="SELECT `id`, `name`  FROM `dom_ski_brands`  WHERE `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getSkiBrandHTML () {
        $arr=$this->getSkiBrand();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }
        $html="<option value=\"\" selected  disabled hidden>please select</option>".$html;

        return $html;
    }

    public function getSkiType()
    {
        $query="SELECT `id`, `name`  FROM `dom_ski_type`  WHERE `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getSkiTypeHTML () {
        $arr=$this->getSkiType();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
         {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
         }

        return $html;
    }

    public function getSkiGender()
    {
        $query="SELECT `id`, `name`  FROM `dom_ski_gender`  WHERE `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getSkiGenderHTML () {
        $arr=$this->getSkiGender();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }

        return $html;
    }

    public function getSkiAbility()
    {
        $query="SELECT `id`, `name`  FROM `dom_ski_ability`  WHERE `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getSkiAbilityHTML () {
        $arr=$this->getSkiAbility();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {
            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }
        $html="<option value=\"\"></option>\n".$html;
        return $html;
    }

    public function getPrice($goods_type)
    {
        $query="SELECT `id`, `name`, `price`, `description`  FROM `prices`  WHERE `goods_type`=? AND `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->bindParam(1, $goods_type, PDO::PARAM_INT);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $arr['price'][$i] = $row[2];
            $arr['description'][$i] = $row[3];
            $i++;
        }

        return $arr;
    }

    public function getPriceHTML ($goods_type) {
        $arr=$this->getPrice($goods_type);

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]." (".$arr['price'][$i]." ".$_SESSION['currency'].")</option>\n";
        }
        $html="<option value=\"\" selected></option>".$html;
        return $html;
    }

    public function getBootBrand()
    {
        $query="SELECT `id`, `name`  FROM `dom_boots_brands`  WHERE `del`='0' ORDER BY `name`;";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getBootBrandHTML () {
        $arr=$this->getBootBrand();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }
            $html="<option value=\"\" selected  disabled hidden>please select</option>".$html;

        return $html;
    }

    public function getBootType()
    {
        $query="SELECT `id`, `name`  FROM `dom_boots_type`  WHERE `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getBootTypeHTML () {
        $arr=$this->getBootType();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }

        return $html;
    }

    public function getBootSize()
    {
        $query="SELECT `id`, `euro`, `mondo`, `uk`, `us`  FROM `dom_boots_size` ;";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['euro'][$i] = $row[1];
            $arr['mondo'][$i] = $row[2];
            $arr['uk'][$i] = $row[3];
            $arr['us'][$i] = $row[4];
            $i++;
        }

        return $arr;
    }

    public function getBootSizeHTML () {
        $arr=$this->getBootSize();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {
            $temp_string=" (mondo ".$arr['mondo'][$i]." /uk ".$arr['uk'][$i]." /us ".$arr['us'][$i].")";
            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['euro'][$i].$temp_string."</option>\n";
        }
        $html="<option value=\"\" selected  disabled hidden>please select</option>".$html;
        return $html;
    }

    public function getBindingByType($type)
    {
        if ($type==1)
        {

            $query="SELECT `id`  FROM `binding`  WHERE  `del`='0' AND type in (1,2,3);";
            $stmt = $this->dataBaseObject->prepare($query);
            $stmt->execute();

            $arr = array();
            $i = 0;

            foreach ($stmt as $row) {

                $arr['id'][$i] = $row[0];
                $arr['name'][$i] = $this->buildItemNumber (2,$row[0],$_SESSION['company']);
                $i++;
            }

            return $arr;

        }

        if ($type==2)
        {

            $query="SELECT `id`  FROM `binding`  WHERE  `del`='0' AND type in (4,5,6);";
            $stmt = $this->dataBaseObject->prepare($query);
            $stmt->execute();

            $arr = array();
            $i = 0;
            foreach ($stmt as $row) {
                $arr['id'][$i] = $row[0];
                $arr['name'][$i] = $this->buildItemNumber (2,$row[0],$_SESSION['company']);
                $i++;
            }

            return $arr;

        }
    }

    public function getBindingByTypeHTML ($type) {
        $arr=$this->getBindingByType($type);

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }
        $html="<option value=\"\"></option>\n".$html;
        return $html;
    }

    public function getSnowboardsType()
    {
        $query="SELECT `id`, `name`  FROM `dom_snowboards_type`  WHERE `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getSnowboardsTypeHTML () {
        $arr=$this->getSnowboardsType();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }

        return $html;
    }

    public function getSnowboardsBrand()
    {
        $query="SELECT `id`, `name`  FROM `dom_snowboards_brands`  WHERE `del`='0' ORDER by `name`;";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getSnowboardsBrandHTML () {
        $arr=$this->getSnowboardsBrand();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }
        $html="<option value=\"\" selected  disabled hidden>please select</option>".$html;

        return $html;
    }

    public function getSnowboardsCamber()
    {
        $query="SELECT `id`, `name`  FROM `dom_snowboards_camber`  WHERE `del`='0';";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getSnowboardsCamberHTML () {
        $arr=$this->getSnowboardsCamber();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }
        $html="<option value=\"\"></option>".$html;

        return $html;
    }

    public function getHelmetBrand()
    {
        $query="SELECT `id`, `name`  FROM `dom_helmets_brands`  WHERE `del`='0' ORDER by `name`;";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $i++;
        }

        return $arr;
    }

    public function getHelmetBrandHTML () {
        $arr=$this->getHelmetBrand();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
        }
        $html="<option value=\"\" selected  disabled hidden>please select</option>".$html;

        return $html;
    }

    public function getHelmetSize() {
        $query="SELECT `id`, `size`, `cm`, `inch`  FROM `dom_helmets_size` ORDER by `id`;";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['size'][$i] = $row[1];
            $arr['cm'][$i] = $row[2];
            $arr['inch'][$i] = $row[3];
            $i++;
        }

        return $arr;
    }

    public function getHelmetSizeHTML () {
        $arr=$this->getHelmetSize();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {

            $html.="<option value=\"".$arr['id'][$i]."\">".$arr['size'][$i]." (sm: ".$arr['cm'][$i]."; inch:".$arr['inch'][$i].")</option>\n";
        }
        $html="<option value=\"\" selected  disabled hidden>please select</option>".$html;

        return $html;
    }

    public function getOthersName()
    {
        $query="SELECT `id`, `name`  FROM `dom_rent_goods`  WHERE id>7;";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $arr['name_en'][$i] = $row[2];
            $arr['name_bg'][$i] = $row[3];
            $i++;
        }

        return $arr;
    }

    public function getOthersNameHTML ($language) {
        $arr=$this-> getOthersName();

        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {
            switch ($language) {
                case 'bg':
                    $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name'][$i]."</option>\n";
                    break;
                case 'de':

                    $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name_de'][$i]."</option>\n";

                    break;
                default:
                    $html.="<option value=\"".$arr['id'][$i]."\">".$arr['name_en'][$i]."</option>\n";
            }

        }
        $html="<option value=\"\" selected  disabled hidden>please select</option>".$html;

        return $html;
    }



    // Check double price name for same goods type
    public function  checkDoubleNewPriceName ($name, $goods_type, $update_id=NULL)
    {
        $query="SELECT `id`  FROM `prices`  WHERE `name` = ? AND goods_type= ?;";
        $stmt = $this->dataBaseObject->prepare($query);

        $stmt->bindParam(1, $name, PDO::PARAM_STR);
        $stmt->bindParam(2, $goods_type, PDO::PARAM_INT);
        $stmt->execute();


        $id=0;
        foreach ($stmt as $row) {
            $id = $row[0];
            if ($id==$update_id)  $id=0; //If update price but not change name no double name error
        }

        if ($id>0) return true;
        else return false;

    }
    // Add new price
    public function addNewPrice ($name, $goods_type, $price, $description)
    {

        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO prices (`name`, `goods_type`, `price`, `description`) 
    VALUES (?, ?, ?, ?)");

            // bind the paramaters
            $stmt->bindParam(1, $name, PDO::PARAM_STR, 100);
            $stmt->bindParam(2, $goods_type, PDO::PARAM_INT);
            $stmt->bindParam(3, $price, PDO::PARAM_STR,10);
            $stmt->bindParam(4, $description, PDO::PARAM_STR);



            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();
            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return $this->dataBaseObject->lastInsertId();

        }

        catch(PDOException $e)
        {
            echo $e->getMessage();
        }

    }
    // Update price
    public function updatePrice ($update_goods, $name, $price, $description)
    {

        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE prices SET `name`=?, `price`=?, `description`=? WHERE id=?");

            // bind the paramaters
            $stmt->bindParam(1, $name, PDO::PARAM_STR, 100);
            $stmt->bindParam(2, $price, PDO::PARAM_STR,10);
            $stmt->bindParam(3, $description, PDO::PARAM_STR);
            $stmt->bindParam(4, $update_goods, PDO::PARAM_INT);



            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            echo $e->getMessage();
        }

    }

    //Delete price
    public function deletePrice($id)
    {
        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE prices SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }
    // Get all prices by goods type
    public function getPricesByGoods($goods_type)
    {
        $query="SELECT `id`, `name`, `price`, `description`  FROM `prices`  WHERE `goods_type`=? AND `del`='0' ORDER BY id DESC;";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->bindParam(1, $goods_type, PDO::PARAM_INT);
        $stmt->execute();


        $arr = array();
        $i = 0;
        foreach ($stmt as $row) {
            $arr['id'][$i] = $row[0];
            $arr['name'][$i] = $row[1];
            $arr['price'][$i] = $row[2];
            $arr['description'][$i] = $row[3];
            $arr['goods_type'][$i] = $goods_type;
            $i++;
        }

        return $arr;
    }

    /* Get full price info */
    public function priceFullInfoById($id)
    {
        $query="SELECT  `name`, `price`, `description`, `goods_type`  FROM `prices`  WHERE `id`=?";
        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $stmt->execute();


        $arr = array();

        foreach ($stmt as $row) {

            $arr['name'] = $row[0];
            $arr['price'] = $row[1];
            $arr['description'] = $row[2];
            $arr['goods_type'] = $row[3];

        }

        return $arr;

    }



    /*Insert new bindings*/
public function insertBindings(
$equipment_type,
$type,
$brand,
$model,
$weight,
$serial_number,
$number_of_uses,
$private_number,
$description,
$year_of_manufacture,
$no_use
)
{

    //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
    // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
    //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
    if ($weight == "") $weight=NULL;
    if ($number_of_uses == "") $number_of_uses=NULL;
    if ($year_of_manufacture == "") $year_of_manufacture=NULL;


    try {
        // prepare
        // prepare the SQL statement
        $stmt = $this->dataBaseObject->prepare("INSERT INTO `binding`( `type`, `brand`, `model`, `weight`, `serial-number`, `number-of-uses`, `private-number`, `description`, `year-of-manufacture`, `no-use`, `date-in-system`) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?)");

        // bind the paramaters
        $stmt->bindParam(1, $type, PDO::PARAM_INT);
        $stmt->bindParam(2, $brand, PDO::PARAM_INT);
        $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
        $stmt->bindParam(4, $weight, PDO::PARAM_INT);
        $stmt->bindParam(5, $serial_number, PDO::PARAM_STR, 100);
        $stmt->bindParam(6, $number_of_uses, PDO::PARAM_INT);
        $stmt->bindParam(7, $private_number, PDO::PARAM_STR,10);
        $stmt->bindParam(8, $description, PDO::PARAM_STR);
        $stmt->bindParam(9, $year_of_manufacture, PDO::PARAM_STR,4);
        $stmt->bindParam(10, $no_use, PDO::PARAM_STR,1);
        $time = date('Y-m-d H:i:s');
        $stmt->bindParam(11, $time, PDO::PARAM_STR);


        // execute the prepared statement
        $stmt->execute();
        $lastInsertId=$this->dataBaseObject->lastInsertId();

        //File management
        if ($lastInsertId>0)
        {
            $number_elements = count($_FILES['file']['name']);

            for ($i = 0; $i < $number_elements; $i = $i + 1) {
                if ($_FILES['file']['name'][$i] != "") {
                    $temp_error = "";
                    $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                    $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                    $this->skiError .= $file_db->getControlErrorMessage();

                    //echo ($this->file_error);
                    if (!$this->skiError) {
                        $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                        $this->skiError .= $file_db->getSaveErrorMessage();
                    }

                }
            }
        }

        /*
        $pdo_query=$stmt->queryString;
        $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


        $history = new  SQL_log_history($this->dataBaseObject);
        $query = $history->interpolateQuery($pdo_query, $arg_list);
        echo ($query);
        */

        //End of file management



        /*
        //system log
                $pdo_query=$stmt->queryString;
                $arg_list = array($realname, $username, $password, $permission);

                $history = new  SQL_log_history($this->dataBaseObject);
                $query = $history->interpolateQuery($pdo_query, $arg_list);

                $time = date('Y-m-d H:i:s');
                $ip_real=$_SERVER['REMOTE_ADDR'];
                $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
         //end of system log
        */

        return $lastInsertId;

    }

    catch(PDOException $e)
    {
        //echo $e->getMessage();
        $this->skiError="Error update row. Message:".$e->getMessage();
    }


}

/*Update bindings*/
    public function updateBindings(
        $id,
        $equipment_type,
        $type,
        $brand,
        $model,
        $weight,
        $serial_number,
        $number_of_uses,
        $private_number,
        $description,
        $year_of_manufacture,
        $no_use
    )
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE  `binding` SET `type`=?, `brand`=?, `model`=?, `weight`=?, 
            `serial-number`=?, `number-of-uses`=?, `private-number`=?, `description`=?, `year-of-manufacture`=?, 
            `no-use`=? WHERE `id`=?");


            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(4, $weight, PDO::PARAM_INT);
            $stmt->bindParam(5, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(6, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(7, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(8, $description, PDO::PARAM_STR);
            $stmt->bindParam(9, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(10, $no_use, PDO::PARAM_STR,1);
            $stmt->bindParam(11, $id, PDO::PARAM_INT);



            // execute the prepared statement
            $result=$stmt->execute();


            //File management

            //if delete only old files
            if ($_POST['delete_picture']==1)
            {
                $file_db_oldFiles = new  DBfileExtend($this->dataBaseObject, 'file',0, "file_objects");
                $file_db_oldFiles->deleteFileNew($id, $equipment_type, constant("PicFilePath"));
            }
            //save new uploads files
                $number_elements = count($_FILES['file']['name']);

                for ($i = 0; $i < $number_elements; $i = $i + 1) {
                    if ($_FILES['file']['name'][$i] != "") {
                        $temp_error = "";
                        $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                        $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                        $this->skiError .= $file_db->getControlErrorMessage();

                        //echo ($this->file_error);
                        if (!$this->skiError) {
                            //first delete old pictures

                            if ($file_db->deleteFileNew($id, $equipment_type, constant("PicFilePath")) ) {
                                $file_db->saveFileDB($id, $equipment_type, constant("PicFilePath"));
                            }
                            $this->skiError .= $file_db->getSaveErrorMessage();
                        }

                    }
                }


            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
            return false;
        }


    }


//Delete binding
    public function deleteBinding($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE binding SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }


    /*Get all data about bindings*/
    public function getBindings ($object_type=2)
    {
        $query="SELECT  binding.id, dom_boots_type.name, binding.type, dom_boots_brands.name, binding.model, binding.weight, binding.`serial-number`, binding.`number-of-uses`, 
                    binding.`private-number`, binding.description, binding.`year-of-manufacture`, binding.`no-use`, binding.`date-in-system`, file_objects.id, file_objects.file_size,
                    binding.brand   
            FROM `binding` 
            LEFT JOIN dom_boots_brands ON binding.brand = dom_boots_brands.id
            LEFT JOIN dom_boots_type ON binding.type =dom_boots_type.id
            LEFT JOIN file_objects ON binding.id=file_objects.object_id AND file_objects.object_type=$object_type
            WHERE binding.del='0'
            ORDER BY binding.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();


        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['type_name'] = $row[1];
            $arr[$i]['type'] = $row[2];
            $arr[$i]['brand_autocomplete'] = $row[3];
            $arr[$i]['model'] = $row[4];
            $arr[$i]['weight'] = $row[5];
            $arr[$i]['serial-number'] = $row[6];
            $arr[$i]['number-of-uses'] = $row[7];
            $arr[$i]['private-number'] = $row[8];
            $arr[$i]['description'] = $row[9];
            $arr[$i]['year-of-manufacture'] = $row[10];
            $arr[$i]['no-use'] = $row[11];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[12]);

            $arr[$i]['file_objects_id'] = $row[13];
            $arr[$i]['file_length'] = $row[14];
            if ($row[13]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[13]."&l=".$row[14]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['brand'] = $row[15];
            $arr[$i]['array_id']=$i;
            $i++;

        }

        return $arr;
    }

    /*Insert new ski*/
    public function insertSki ( $equipment_type,
                               $type,
                               $brand,
                               $model,
                               $gender,
                               $price_category,
                               $binding_id,
                               $lengths,
                               $sidecut_top,
                               $sidecut_weist,
                               $sidecut_tail,
                               $radius,
                               $weight,
                               $ability,
                               $serial_number,
                               $number_of_uses,
                               $private_number,
                               $description,
                               $year_of_manufacture,
                                $in_depot,
                               $where_in_depot,
                               $no_use)
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($lengths == "") $lengths=NULL;
        if ($sidecut_top == "") $sidecut_top=NULL;
        if ($sidecut_weist == "") $sidecut_weist=NULL;
        if ($sidecut_tail == "") $sidecut_tail=NULL;
        if ($radius == "") $radius=NULL;
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO `ski`(`type`, `brand`, `model`, `gender`, `price-category`, `binding-id`, `lengths`, `sidecut-top`, `sidecut-weist`, `sidecut-tail`,
            `radius`, `weight`, `ability`, `serial-number`, `number-of-uses`, `private-number`, `description`, `year-of-manufacture`, `in_depot`, `where_in_depot`, `no-use`, `date-in-system`) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(4, $gender, PDO::PARAM_INT);
            $stmt->bindParam(5, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(6, $binding_id, PDO::PARAM_INT);
            $stmt->bindParam(7, $lengths, PDO::PARAM_INT);
            $stmt->bindParam(8, $sidecut_top, PDO::PARAM_INT);
            $stmt->bindParam(9, $sidecut_weist, PDO::PARAM_INT);
            $stmt->bindParam(10, $sidecut_tail, PDO::PARAM_INT);
            $stmt->bindParam(11, $radius, PDO::PARAM_INT);
            $stmt->bindParam(12, $weight, PDO::PARAM_INT);
            $stmt->bindParam(13, $ability, PDO::PARAM_INT);
            $stmt->bindParam(14, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(15, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(16, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(17, $description, PDO::PARAM_STR);
            $stmt->bindParam(18, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(19, $in_depot, PDO::PARAM_INT);
            $stmt->bindParam(20, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(21, $no_use, PDO::PARAM_STR,1);
            $time = date('Y-m-d H:i:s');
            $stmt->bindParam(22, $time, PDO::PARAM_STR);


            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();

            //File management
            if ($lastInsertId>0)
            {
                $number_elements = count($_FILES['file']['name']);

                for ($i = 0; $i < $number_elements; $i = $i + 1) {
                    if ($_FILES['file']['name'][$i] != "") {
                        $temp_error = "";
                        $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                        $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                        $this->skiError .= $file_db->getControlErrorMessage();

                        if (!$this->skiError) {
                            $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                            $this->skiError .= $file_db->getSaveErrorMessage();
                        }

                    }
                }
            }

            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return $lastInsertId;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
        }

    }


    /*Get all data about ski*/
    public function getSkis ($object_type=1)
    {
        $query="SELECT  ski.id, ski.type, dom_ski_type.name, ski.brand, dom_ski_brands.name, ski.model, ski.gender, dom_ski_gender.name, ski.`price-category`, prices.name, prices.price, ski.`binding-id`, ski.lengths, 
                    ski.`sidecut-top`, ski.`sidecut-weist`, ski.`sidecut-tail`, ski.radius, ski.weight, ski.ability, dom_ski_ability.name, ski.`serial-number`, ski.`number-of-uses`,
                    ski.`private-number`, ski.description, ski.`year-of-manufacture`, ski.in_depot, ski.where_in_depot, ski.`no-use`, ski.`date-in-system`, file_objects.id, file_objects.file_size
                      
            FROM `ski`
            LEFT JOIN dom_ski_type ON dom_ski_type.id = ski.type
            LEFT JOIN dom_ski_brands ON  dom_ski_brands.id = ski.brand
            LEFT JOIN dom_ski_gender ON  dom_ski_gender.id = ski.gender
            LEFT JOIN prices ON  prices.id = ski.`price-category`
            LEFT JOIN dom_ski_ability ON  dom_ski_ability.id = ski.ability 
            LEFT JOIN file_objects ON ski.id=file_objects.object_id AND file_objects.object_type=$object_type
            WHERE ski.del='0'
            ORDER BY ski.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();

        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['type'] = $row[1];
            $arr[$i]['type_name'] = $row[2];
            $arr[$i]['brand'] = $row[3];
            $arr[$i]['brand_autocomplete'] = $row[4];
            $arr[$i]['model'] = $row[5];
            $arr[$i]['gender'] = $row[6];
            $arr[$i]['gender_name'] = $row[7];
            $arr[$i]['price-category'] = $row[8];
            $arr[$i]['price_name'] = $row[9];
            $arr[$i]['price_value'] = $row[10];
            $arr[$i]['binding-id'] = $row[11];
            $arr[$i]['binding_number']=$this->buildItemNumber (2,$row[11],$_SESSION['company']);
            $arr[$i]['lengths'] = $row[12];

            $arr[$i]['sidecut-top'] = $row[13];
            $arr[$i]['sidecut-weist'] = $row[14];
            $arr[$i]['sidecut-tail'] = $row[15];
            $arr[$i]['radius'] = $row[16];
            $arr[$i]['weight'] = $row[17];
            $arr[$i]['ability'] = $row[18];
            $arr[$i]['ability_name'] = $row[19];
            $arr[$i]['serial-number'] = $row[20];
            $arr[$i]['number-of-uses'] = $row[21];

            $arr[$i]['private-number'] = $row[22];
            $arr[$i]['description'] = $row[23];
            $arr[$i]['year-of-manufacture'] = $row[24];
            $arr[$i]['in_depot'] = $row[25];
            $arr[$i]['where_in_depot']= $row[26];

            if ($row[26] == 0 OR $row[26]==NULL) $arr[$i]['where_in_depot_autocomplete']="out of depot";
            else {
                $tempArr=$this->getAllDepotsRecordsJSON();
                $t=$row[26]-1;
                $arr[$i]['where_in_depot_autocomplete'] = $tempArr[$t]['label'];
            }

            $arr[$i]['no-use'] = $row[27];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[28]);
            $arr[$i]['file_objects_id'] = $row[29];
            $arr[$i]['file_length'] = $row[30];
            if ($row[29]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[29]."&l=".$row[30]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['array_id']=$i;

            $i++;

        }

        return $arr;
    }


    public function updateSkis(
        $id,
        $equipment_type,
        $type,
        $brand,
        $model,
        $gender,
        $price_category,
        $binding_id,
        $lengths,
        $sidecut_top,
        $sidecut_weist,
        $sidecut_tail,
        $radius,
        $weight,
        $ability,
        $serial_number,
        $number_of_uses,
        $private_number,
        $description,
        $year_of_manufacture,
        $where_in_depot,
        $in_depot,
        $no_use
    )
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE `ski` SET `type`=?,`brand`=?,`model`=?,`gender`=?,`price-category`=?,
            `binding-id`=?,`lengths`=?,`sidecut-top`=?,`sidecut-weist`=?,`sidecut-tail`=?,`radius`=?,
            `weight`=?,`ability`=?,`serial-number`=?,`number-of-uses`=?,`private-number`=?,`description`=?,
            `year-of-manufacture`=?,`where_in_depot`=?,`in_depot`=?,`no-use`=?  WHERE `id`=?");


            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(4, $gender, PDO::PARAM_INT);
            $stmt->bindParam(5, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(6, $binding_id, PDO::PARAM_INT);
            $stmt->bindParam(7, $lengths, PDO::PARAM_INT);
            $stmt->bindParam(8, $sidecut_top, PDO::PARAM_INT);
            $stmt->bindParam(9, $sidecut_weist, PDO::PARAM_INT);
            $stmt->bindParam(10, $sidecut_tail, PDO::PARAM_INT);
            $stmt->bindParam(11, $radius, PDO::PARAM_INT);
            $stmt->bindParam(12, $weight, PDO::PARAM_INT);
            $stmt->bindParam(13, $ability, PDO::PARAM_INT);
            $stmt->bindParam(14, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(15, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(16, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(17, $description, PDO::PARAM_STR);
            $stmt->bindParam(18, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(19, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(20, $in_depot, PDO::PARAM_INT);
            $stmt->bindParam(21, $no_use, PDO::PARAM_STR,1);
            $stmt->bindParam(22, $id, PDO::PARAM_INT);



            // execute the prepared statement
            $result=$stmt->execute();


            //File management

            //if delete only old files
            $delete_picture=$_POST['delete_picture'] ?? null;
            if ($delete_picture==1)
            {
                $file_db_oldFiles = new  DBfileExtend($this->dataBaseObject, 'file',0, "file_objects");
                $file_db_oldFiles->deleteFileNew($id, $equipment_type, constant("PicFilePath"));
            }
            //save new uploads files
            $number_elements = count($_FILES['file']['name']);

            for ($i = 0; $i < $number_elements; $i = $i + 1) {
                if ($_FILES['file']['name'][$i] != "") {
                    $temp_error = "";
                    $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                    $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                    $this->skiError .= $file_db->getControlErrorMessage();

                    //echo ($this->file_error);
                    if (!$this->skiError) {
                        //first delete old pictures

                        if ($file_db->deleteFileNew($id, $equipment_type, constant("PicFilePath")) ) {
                            $file_db->saveFileDB($id, $equipment_type, constant("PicFilePath"));
                        }
                        $this->skiError .= $file_db->getSaveErrorMessage();
                    }

                }
            }


            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
            return false;
        }


    }


//Delete ski
    public function deleteSki($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE ski SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }



    //Get all depots record
    private function getAllDepotsRecords ()
{
    $query="SELECT * FROM `depot`";

    $stmt = $this->dataBaseObject->prepare($query);
    $stmt->execute();

    $arr = array();
    $i=0;
    foreach ($stmt as $row) {
        $arr['id'][$i]=$row[0];
        $arr['name'][$i] = $row[1];
        $arr['parent'][$i] = $row[2];
        $i++;
    }

    return $arr;
}

    private function findParent($id,$arr)
    {
        $ret = '';
        $res=array_search ( $id , $arr['id'] );

        if ($res !== false){
            $t=$arr['id'][$res];
            $ret="/".$arr['name'][$res].$this->findParent ( $arr['parent'][$res] , $arr );
        }


        return $ret;
    }

    // getAllDepotsRecordsJSON Не се използва. В по-ранни версии служи за autocomplete за местата в склада
    // Използва се със следния HTML код
    /*
                           <div class="form-row">
                                <label for="where_in_depot_input"><?=$lang[54]?></label>
                                <input type="text" id="where_in_depot_input" class="where_in_depot_input" name="where_in_depot_autocomplete">
                                <input type="hidden" id="where_in_depot" name="where_in_depot">
                            </div>
     */
    public function  getAllDepotsRecordsJSON ()
     {
         $arr=$this->getAllDepotsRecords();
         for ($i=0; $i<count($arr['id']); $i++) {
             $pathArr[$i]['label']=$arr['name'][$i].$this->findParent($arr['parent'][$i], $arr);
             $pathArr[$i]['value']=$arr['id'][$i];

         }
         return $pathArr;

     }

    public function  getAllDepotsRecordsHTML ()
    {
         $arr=$this->getAllDepotsRecords();
        $html="";
        for ($i=0;$i<count($arr['id']);$i++)
        {
            if ($i==0) {
                      $html.="<option value=\"".$arr['id'][$i]."\" selected>".$arr['name'][$i]."</option>\n";
                continue;
                      }
             $path=$arr['name'][$i].$this->findParent($arr['parent'][$i], $arr);;
            $html.="<option value=\"".$arr['id'][$i]."\">".$path."</option>\n";
        }
        $html="<option value=\"\">out of depot</option>".$html;
        return $html;

    }


     //Insert Boots

    public function insertBoots ( $equipment_type,
                                $type,
                                $brand,
                                $model,
                                $gender,
                                $size,
                                $flex,
                                $last,
                                $price_category,
                                  $weight,
                                $serial_number,
                                $number_of_uses,
                                $private_number,
                                $description,
                                $year_of_manufacture,
                                $where_in_depot,
                                $no_use)
    {
        //Когато имаме integer  и mysql и имаме празна post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($size == "") $size=NULL;
        if ($flex == "") $flex=NULL;
        if ($last == "") $last=NULL;
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO `boots`(`type`, `brand`, `model`, `gender`, `size`,`flex`,`last`, `price-category`, `weight`, `serial-number`, `number-of-uses`, `private-number`,
           `description`, `year-of-manufacture`, `where_in_depot`, `no-use`, `date-in-system`) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(4, $gender, PDO::PARAM_INT);
            $stmt->bindParam(5, $size, PDO::PARAM_INT);
            $stmt->bindParam(6, $flex, PDO::PARAM_INT);
            $stmt->bindParam(7, $last, PDO::PARAM_INT);
            $stmt->bindParam(8, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(9, $weight, PDO::PARAM_INT);
            $stmt->bindParam(10, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(11, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(12, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(13, $description, PDO::PARAM_STR);
            $stmt->bindParam(14, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(15, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(16, $no_use, PDO::PARAM_STR,1);
            $time = date('Y-m-d H:i:s');
            $stmt->bindParam(17, $time, PDO::PARAM_STR);


            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();

            //File management
            if ($lastInsertId>0)
            {
                $number_elements = count($_FILES['file']['name']);

                for ($i = 0; $i < $number_elements; $i = $i + 1) {
                    if ($_FILES['file']['name'][$i] != "") {
                        $temp_error = "";
                        $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                        $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                        $this->skiError .= $file_db->getControlErrorMessage();

                        //echo ($this->file_error);
                        if (!$this->skiError) {
                            $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                            $this->skiError .= $file_db->getSaveErrorMessage();
                        }

                    }
                }
            }

            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return $lastInsertId;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
        }

    }


    //Update Boots
    public function updateBoots(
        $id,
        $equipment_type,
        $type,
        $brand,
        $model,
        $gender,
        $size,
        $flex,
        $last,
        $price_category,
        $weight,
        $serial_number,
        $number_of_uses,
        $private_number,
        $description,
        $year_of_manufacture,
        $where_in_depot,
        $no_use
    )
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($size == "") $size=NULL;
        if ($flex == "") $flex=NULL;
        if ($last == "") $last=NULL;
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE `boots` SET `type`=?,`brand`=?,`model`=?,`gender`=?, `size`=?, `flex`=?, `last`=?, `price-category`=?,
                `weight`=?,`serial-number`=?,`number-of-uses`=?,`private-number`=?,`description`=?,
                `year-of-manufacture`=?,`where_in_depot`=?,`no-use`=?  WHERE `id`=?");


            // bind the paramaters

                $stmt->bindParam(1, $type, PDO::PARAM_INT);
                $stmt->bindParam(2, $brand, PDO::PARAM_INT);
                $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
                $stmt->bindParam(4, $gender, PDO::PARAM_INT);
                $stmt->bindParam(5, $size, PDO::PARAM_INT);
                $stmt->bindParam(6, $flex, PDO::PARAM_INT);
                $stmt->bindParam(7, $last, PDO::PARAM_INT);
                $stmt->bindParam(8, $price_category, PDO::PARAM_INT);
                $stmt->bindParam(9, $weight, PDO::PARAM_INT);
                $stmt->bindParam(10, $serial_number, PDO::PARAM_STR, 100);
                $stmt->bindParam(11, $number_of_uses, PDO::PARAM_INT);
                $stmt->bindParam(12, $private_number, PDO::PARAM_STR,10);
                $stmt->bindParam(13, $description, PDO::PARAM_STR);
                $stmt->bindParam(14, $year_of_manufacture, PDO::PARAM_STR,4);
                $stmt->bindParam(15, $where_in_depot, PDO::PARAM_INT);
                $stmt->bindParam(16, $no_use, PDO::PARAM_STR,1);
                $stmt->bindParam(17, $id, PDO::PARAM_INT);



            // execute the prepared statement
            $result=$stmt->execute();


            //File management

            //if delete only old files
            if ($_POST['delete_picture']==1)
            {
                $file_db_oldFiles = new  DBfileExtend($this->dataBaseObject, 'file',0, "file_objects");
                $file_db_oldFiles->deleteFileNew($id, $equipment_type, constant("PicFilePath"));
            }
            //save new uploads files
            $number_elements = count($_FILES['file']['name']);

            for ($i = 0; $i < $number_elements; $i = $i + 1) {
                if ($_FILES['file']['name'][$i] != "") {
                    $temp_error = "";
                    $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                    $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                    $this->skiError .= $file_db->getControlErrorMessage();

                    //echo ($this->file_error);
                    if (!$this->skiError) {
                        //first delete old pictures

                        if ($file_db->deleteFileNew($id, $equipment_type, constant("PicFilePath")) ) {
                            $file_db->saveFileDB($id, $equipment_type, constant("PicFilePath"));
                        }
                        $this->skiError .= $file_db->getSaveErrorMessage();
                    }

                }
            }


            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
            return false;
        }


    }


    /*Get all data about boots*/
    public function getBoots ($object_type=3)
    {
        $query="SELECT  boots.id, boots.type, dom_boots_type.name, boots.brand, dom_boots_brands.name, boots.model, boots.gender,  dom_ski_gender.name,
                        boots.`size`, dom_boots_size.euro, dom_boots_size.mondo, dom_boots_size.uk, dom_boots_size.us,
                         boots.flex, boots.last, boots.`price-category`, prices.name, prices.price, 
                     boots.weight, boots.`serial-number`, boots.`number-of-uses`,
                    boots.`private-number`, boots.description, boots.`year-of-manufacture`, boots.where_in_depot, boots.`no-use`, boots.`date-in-system`, file_objects.id, file_objects.file_size
                      
            FROM `boots`
            LEFT JOIN dom_boots_type ON dom_boots_type.id = boots.type
            LEFT JOIN dom_boots_brands ON  dom_boots_brands.id = boots.brand
            LEFT JOIN dom_ski_gender ON  dom_ski_gender.id = boots.gender
            LEFT JOIN prices ON  prices.id = boots.`price-category`
            LEFT JOIN dom_boots_size ON  dom_boots_size.id = boots.size 
            LEFT JOIN file_objects ON boots.id=file_objects.object_id AND file_objects.object_type=$object_type
            WHERE boots.del='0'
            ORDER BY boots.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();

        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['type'] = $row[1];
            $arr[$i]['type_name'] = $row[2];
            $arr[$i]['brand'] = $row[3];
            $arr[$i]['brand_autocomplete'] = $row[4];
            $arr[$i]['model'] = $row[5];
            $arr[$i]['gender'] = $row[6];
            $arr[$i]['gender_name'] = $row[7];

            $arr[$i]['size'] = $row[8];
            $arr[$i]['size_euro'] = $row[9];
            $arr[$i]['size_mondo'] = $row[10];
            $arr[$i]['size_uk'] = $row[11];
            $arr[$i]['size_us'] = $row[12];

            $arr[$i]['flex'] = $row[13];
            $arr[$i]['last'] = $row[14];
            $arr[$i]['price-category'] = $row[15];
            $arr[$i]['price_name'] = $row[16];
            $arr[$i]['price_value'] = $row[17];

            $arr[$i]['weight'] = $row[18];
            $arr[$i]['serial-number'] = $row[19];
            $arr[$i]['number-of-uses'] = $row[20];

            $arr[$i]['private-number'] = $row[21];
            $arr[$i]['description'] = $row[22];
            $arr[$i]['year-of-manufacture'] = $row[23];
            $arr[$i]['where_in_depot']= $row[24];
            $tempArr=$this->getAllDepotsRecordsJSON();
            $t=$row[24]-1;

            if ($row[24] == 0 OR $row[24]==NULL) $arr[$i]['where_in_depot_autocomplete']="out of depot";
            else {
                $tempArr=$this->getAllDepotsRecordsJSON();
                $t=$row[24]-1;
                $arr[$i]['where_in_depot_autocomplete'] = $tempArr[$t]['label'];
            }


            $arr[$i]['no-use'] = $row[25];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[26]);
            $arr[$i]['file_objects_id'] = $row[27];
            $arr[$i]['file_length'] = $row[28];
            if ($row[27]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[27]."&l=".$row[28]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['array_id']=$i;



            $i++;

        }

        return $arr;
    }


     //Delete boots
    public function deleteBoots($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE boots SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }


    /*Get all data about snowboards*/
    public function getSnowboards ($object_type=4)
    {
        $query="SELECT  snowboards.id, snowboards.type, dom_snowboards_type.name, snowboards.brand, dom_snowboards_brands.name, snowboards.model,  snowboards.`price-category`, prices.name, prices.price, snowboards.`binding-id`, snowboards.lengths, 
                    snowboards.`camber`, dom_snowboards_camber.name,  snowboards.weight, snowboards.`serial-number`, snowboards.`number-of-uses`,
                    snowboards.`private-number`, snowboards.description, snowboards.`year-of-manufacture`, snowboards.where_in_depot, snowboards.`no-use`, snowboards.`date-in-system`, file_objects.id, file_objects.file_size
                      
            FROM `snowboards`
            LEFT JOIN dom_snowboards_type ON dom_snowboards_type.id = snowboards.type
            LEFT JOIN dom_snowboards_brands ON  dom_snowboards_brands.id = snowboards.brand
            LEFT JOIN prices ON  prices.id = snowboards.`price-category`
            LEFT JOIN dom_snowboards_camber ON  snowboards.camber = dom_snowboards_camber.id
            LEFT JOIN file_objects ON snowboards.id=file_objects.object_id AND file_objects.object_type=$object_type
            WHERE snowboards.del='0'
            ORDER BY snowboards.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();

        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['type'] = $row[1];
            $arr[$i]['type_name'] = $row[2];
            $arr[$i]['brand'] = $row[3];
            $arr[$i]['brand_autocomplete'] = $row[4];
            $arr[$i]['model'] = $row[5];
            $arr[$i]['price-category'] = $row[6];
            $arr[$i]['price_name'] = $row[7];
            $arr[$i]['price_value'] = $row[8];
            $arr[$i]['binding-id'] = $row[9];
            $arr[$i]['binding_number']=$this->buildItemNumber (2,$row[9],$_SESSION['company']);
            $arr[$i]['lengths'] = $row[10];
            $arr[$i]['camber'] = $row[11];
            $arr[$i]['camber_name'] = $row[12];
            $arr[$i]['weight'] = $row[13];
            $arr[$i]['serial-number'] = $row[14];
            $arr[$i]['number-of-uses'] = $row[15];
            $arr[$i]['private-number'] = $row[16];
            $arr[$i]['description'] = $row[17];
            $arr[$i]['year-of-manufacture'] = $row[18];
            $arr[$i]['where_in_depot']= $row[19];
            if ($row[19] == 0 OR $row[19]==NULL) $arr[$i]['where_in_depot_autocomplete']="out of depot";
            else {
                $tempArr=$this->getAllDepotsRecordsJSON();
                $t=$row[19]-1;
                $arr[$i]['where_in_depot_autocomplete'] = $tempArr[$t]['label'];
            }
            $arr[$i]['no-use'] = $row[20];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[21]);
            $arr[$i]['file_objects_id'] = $row[22];
            $arr[$i]['file_length'] = $row[23];
            if ($row[22]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[22]."&l=".$row[23]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['array_id']=$i;

            $i++;

        }

        return $arr;
    }

    /*Insert new snowboard*/
    public function insertSnowboard ( $equipment_type,
                                $type,
                                $brand,
                                $model,
                                $price_category,
                                $binding_id,
                                $lengths,
                                $camber,
                                $weight,
                                $serial_number,
                                $number_of_uses,
                                $private_number,
                                $description,
                                $year_of_manufacture,
                                $where_in_depot,
                                $no_use)
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($lengths == "") $lengths=NULL;
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO `snowboards`(`type`, `brand`, `model`,  `price-category`, `binding-id`, `lengths`, `camber`,
          `weight`, `serial-number`, `number-of-uses`, `private-number`, `description`, `year-of-manufacture`,  `where_in_depot`, `no-use`, `date-in-system`) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);

            $stmt->bindParam(4, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(5, $binding_id, PDO::PARAM_INT);
            $stmt->bindParam(6, $lengths, PDO::PARAM_INT);
            $stmt->bindParam(7, $camber, PDO::PARAM_INT);



            $stmt->bindParam(8, $weight, PDO::PARAM_INT);

            $stmt->bindParam(9, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(10, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(11, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(12, $description, PDO::PARAM_STR);
            $stmt->bindParam(13, $year_of_manufacture, PDO::PARAM_STR,4);

            $stmt->bindParam(14, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(15, $no_use, PDO::PARAM_STR,1);
            $time = date('Y-m-d H:i:s');
            $stmt->bindParam(16, $time, PDO::PARAM_STR);


            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();

            //File management
            if ($lastInsertId>0)
            {
                $number_elements = count($_FILES['file']['name']);

                for ($i = 0; $i < $number_elements; $i = $i + 1) {
                    if ($_FILES['file']['name'][$i] != "") {
                        $temp_error = "";
                        $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                        $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                        $this->skiError .= $file_db->getControlErrorMessage();

                        //echo ($this->file_error);
                        if (!$this->skiError) {
                            $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                            $this->skiError .= $file_db->getSaveErrorMessage();
                        }

                    }
                }
            }

            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log

            */

            return $lastInsertId;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
        }

    }

  /* Update Snowboards */
    public function updateSnowboard(
        $id,
        $equipment_type,
        $type,
        $brand,
        $model,
        $price_category,
        $binding_id,
        $lengths,
        $camber,
        $weight,
        $serial_number,
        $number_of_uses,
        $private_number,
        $description,
        $year_of_manufacture,
        $where_in_depot,
        $no_use
    )
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE `snowboards` SET `type`=?,`brand`=?,`model`=?, `price-category`=?,
            `binding-id`=?,`lengths`=?,`camber`=?,
            `weight`=?,`serial-number`=?,`number-of-uses`=?,`private-number`=?,`description`=?,
            `year-of-manufacture`=?,`where_in_depot`=?,`no-use`=?  WHERE `id`=?");


            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(4, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(5, $binding_id, PDO::PARAM_INT);
            $stmt->bindParam(6, $lengths, PDO::PARAM_INT);
            $stmt->bindParam(7, $camber, PDO::PARAM_INT);
            $stmt->bindParam(8, $weight, PDO::PARAM_INT);
            $stmt->bindParam(9, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(10, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(11, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(12, $description, PDO::PARAM_STR);
            $stmt->bindParam(13, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(14, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(15, $no_use, PDO::PARAM_STR,1);
            $stmt->bindParam(16, $id, PDO::PARAM_INT);



            // execute the prepared statement
            $result=$stmt->execute();


            //File management

            //if delete only old files
            if ($_POST['delete_picture']==1)
            {
                $file_db_oldFiles = new  DBfileExtend($this->dataBaseObject, 'file',0, "file_objects");
                $file_db_oldFiles->deleteFileNew($id, $equipment_type, constant("PicFilePath"));
            }
            //save new uploads files
            $number_elements = count($_FILES['file']['name']);

            for ($i = 0; $i < $number_elements; $i = $i + 1) {
                if ($_FILES['file']['name'][$i] != "") {
                    $temp_error = "";
                    $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                    $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                    $this->skiError .= $file_db->getControlErrorMessage();

                    //echo ($this->file_error);
                    if (!$this->skiError) {
                        //first delete old pictures

                        if ($file_db->deleteFileNew($id, $equipment_type, constant("PicFilePath")) ) {
                            $file_db->saveFileDB($id, $equipment_type, constant("PicFilePath"));
                        }
                        $this->skiError .= $file_db->getSaveErrorMessage();
                    }

                }
            }


            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
            return false;
        }


    }

    //Delete Snowboards
    public function deleteSnowboard($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE snowboards SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }




    /*Get all data about poles*/
    public function getPoles($object_type=5)
    {
        $query="SELECT  pole.id,  pole.brand, dom_ski_brands.name, pole.model,  pole.`price-category`, prices.name, prices.price,  pole.lengths, 
                      pole.weight, pole.`serial-number`, pole.`number-of-uses`,
                    pole.`private-number`, pole.description, pole.`year-of-manufacture`, pole.where_in_depot, pole.`no-use`, pole.`date-in-system`, file_objects.id, file_objects.file_size
                      
            FROM `pole`
            LEFT JOIN dom_ski_brands ON  dom_ski_brands.id = pole.brand
            LEFT JOIN prices ON  prices.id = pole.`price-category`
            LEFT JOIN file_objects ON pole.id=file_objects.object_id AND file_objects.object_type=$object_type
            WHERE pole.del='0'
            ORDER BY pole.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();

        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['brand'] = $row[1];
            $arr[$i]['brand_autocomplete'] = $row[2];
            $arr[$i]['model'] = $row[3];
            $arr[$i]['price-category'] = $row[4];
            $arr[$i]['price_name'] = $row[5];
            $arr[$i]['price_value'] = $row[6];
            $arr[$i]['lengths'] = $row[7];
            $arr[$i]['weight'] = $row[8];
            $arr[$i]['serial-number'] = $row[9];
            $arr[$i]['number-of-uses'] = $row[10];
            $arr[$i]['private-number'] = $row[11];
            $arr[$i]['description'] = $row[12];
            $arr[$i]['year-of-manufacture'] = $row[13];
            $arr[$i]['where_in_depot']= $row[14];
            if ($row[14] == 0 OR $row[14]==NULL) $arr[$i]['where_in_depot_autocomplete']="out of depot";
            else {
                $tempArr=$this->getAllDepotsRecordsJSON();
                $t=$row[14]-1;
                $arr[$i]['where_in_depot_autocomplete'] = $tempArr[$t]['label'];
            }
            $arr[$i]['no-use'] = $row[15];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[16]);
            $arr[$i]['file_objects_id'] = $row[17];
            $arr[$i]['file_length'] = $row[18];
            if ($row[17]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[17]."&l=".$row[18]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['array_id']=$i;

            $i++;

        }

        return $arr;
    }

    /*Insert new poles*/
    public function insertPoles ( $equipment_type,
                                      $brand,
                                      $model,
                                      $price_category,
                                      $lengths,
                                      $weight,
                                      $serial_number,
                                      $number_of_uses,
                                      $private_number,
                                      $description,
                                      $year_of_manufacture,
                                      $where_in_depot,
                                      $no_use)
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($lengths == "") $lengths=NULL;
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO `pole`(`brand`, `model`,  `price-category`,  `lengths`,
          `weight`, `serial-number`, `number-of-uses`, `private-number`, `description`, `year-of-manufacture`,  `where_in_depot`, `no-use`, `date-in-system`) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");

            // bind the paramaters

            $stmt->bindParam(1, $brand, PDO::PARAM_INT);
            $stmt->bindParam(2, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(3, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(4, $lengths, PDO::PARAM_INT);
            $stmt->bindParam(5, $weight, PDO::PARAM_INT);
            $stmt->bindParam(6, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(7, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(8, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(9, $description, PDO::PARAM_STR);
            $stmt->bindParam(10, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(11, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(12, $no_use, PDO::PARAM_STR,1);
            $time = date('Y-m-d H:i:s');
            $stmt->bindParam(13, $time, PDO::PARAM_STR);


            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();

            //File management
            if ($lastInsertId>0)
            {
                $number_elements = count($_FILES['file']['name']);

                for ($i = 0; $i < $number_elements; $i = $i + 1) {
                    if ($_FILES['file']['name'][$i] != "") {
                        $temp_error = "";
                        $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                        $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                        $this->skiError .= $file_db->getControlErrorMessage();

                        //echo ($this->file_error);
                        if (!$this->skiError) {
                            $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                            $this->skiError .= $file_db->getSaveErrorMessage();
                        }

                    }
                }
            }

            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log

            */

            return $lastInsertId;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
        }

    }

    /* Update Poles */
    public function updatePoles(
        $id,
        $equipment_type,
        $brand,
        $model,
        $price_category,
        $lengths,
        $weight,
        $serial_number,
        $number_of_uses,
        $private_number,
        $description,
        $year_of_manufacture,
        $where_in_depot,
        $no_use
    )
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE `pole` SET `brand`=?,`model`=?, `price-category`=?,
            `lengths`=?,
            `weight`=?,`serial-number`=?,`number-of-uses`=?,`private-number`=?,`description`=?,
            `year-of-manufacture`=?,`where_in_depot`=?,`no-use`=?  WHERE `id`=?");


            // bind the paramaters

            $stmt->bindParam(1, $brand, PDO::PARAM_INT);
            $stmt->bindParam(2, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(3, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(4, $lengths, PDO::PARAM_INT);
            $stmt->bindParam(5, $weight, PDO::PARAM_INT);
            $stmt->bindParam(6, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(7, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(8, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(9, $description, PDO::PARAM_STR);
            $stmt->bindParam(10, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(11, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(12, $no_use, PDO::PARAM_STR,1);
            $stmt->bindParam(13, $id, PDO::PARAM_INT);



            // execute the prepared statement
            $result=$stmt->execute();


            //File management

            //if delete only old files
            if ($_POST['delete_picture']==1)
            {
                $file_db_oldFiles = new  DBfileExtend($this->dataBaseObject, 'file',0, "file_objects");
                $file_db_oldFiles->deleteFileNew($id, $equipment_type, constant("PicFilePath"));
            }
            //save new uploads files
            $number_elements = count($_FILES['file']['name']);

            for ($i = 0; $i < $number_elements; $i = $i + 1) {
                if ($_FILES['file']['name'][$i] != "") {
                    $temp_error = "";
                    $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                    $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                    $this->skiError .= $file_db->getControlErrorMessage();

                    //echo ($this->file_error);
                    if (!$this->skiError) {
                        //first delete old pictures

                        if ($file_db->deleteFileNew($id, $equipment_type, constant("PicFilePath")) ) {
                            $file_db->saveFileDB($id, $equipment_type, constant("PicFilePath"));
                        }
                        $this->skiError .= $file_db->getSaveErrorMessage();
                    }

                }
            }


            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
            return false;
        }


    }

    //Delete Poles
    public function deletePoles($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE pole SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }



    /*Get all data about helmets*/
    public function getHelmet ($object_type=6)
    {
        $query="SELECT  helmets.id, helmets.type,  helmets.brand, dom_helmets_brands.name, helmets.model, helmets.`size`, dom_helmets_size.`size`, dom_helmets_size.cm, dom_helmets_size.inch,
                      helmets.`price-category`, prices.name, prices.price,
                     helmets.weight, helmets.`serial-number`, helmets.`number-of-uses`,
                    helmets.`private-number`, helmets.description, helmets.`year-of-manufacture`, helmets.where_in_depot, helmets.`no-use`, helmets.`date-in-system`, file_objects.id, file_objects.file_size
                      
            FROM `helmets`
            
            LEFT JOIN dom_helmets_brands ON  dom_helmets_brands.id = helmets.brand
            LEFT JOIN prices ON  prices.id = helmets.`price-category`
            LEFT JOIN dom_helmets_size ON  helmets.size = dom_helmets_size.id
            LEFT JOIN file_objects ON helmets.id=file_objects.object_id AND file_objects.object_type=$object_type
            WHERE helmets.del='0'
            ORDER BY helmets.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();

        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['type'] = $row[1];  //for futute use
            //$arr[$i]['type_name'] = $row[2];
            $arr[$i]['brand'] = $row[2];
            $arr[$i]['brand_autocomplete'] = $row[3];
            $arr[$i]['model'] = $row[4];

            $arr[$i]['size'] = $row[5];
            $arr[$i]['name_size'] = $row[6];
            $arr[$i]['name_cm'] = $row[7];
            $arr[$i]['name_inch'] = $row[8];

            $arr[$i]['price-category'] = $row[9];
            $arr[$i]['price_name'] = $row[10];
            $arr[$i]['price_value'] = $row[11];


            $arr[$i]['weight'] = $row[12];
            $arr[$i]['serial-number'] = $row[13];
            $arr[$i]['number-of-uses'] = $row[14];
            $arr[$i]['private-number'] = $row[15];
            $arr[$i]['description'] = $row[16];
            $arr[$i]['year-of-manufacture'] = $row[17];
            $arr[$i]['where_in_depot']= $row[18];
            if ($row[18] == 0 OR $row[18]==NULL) $arr[$i]['where_in_depot_autocomplete']="out of depot";
            else {
                $tempArr=$this->getAllDepotsRecordsJSON();
                $t=$row[18]-1;
                $arr[$i]['where_in_depot_autocomplete'] = $tempArr[$t]['label'];
            }
            $arr[$i]['no-use'] = $row[19];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[20]);
            $arr[$i]['file_objects_id'] = $row[21];
            $arr[$i]['file_length'] = $row[22];
            if ($row[21]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[21]."&l=".$row[22]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['array_id']=$i;

            $i++;

        }

        return $arr;
    }

    /*Insert new Helmet*/
    public function insertHelmet ( $equipment_type,
                                      $type,
                                      $brand,
                                      $model,
                                      $size,
                                      $price_category,
                                      $weight,
                                      $serial_number,
                                      $number_of_uses,
                                      $private_number,
                                      $description,
                                      $year_of_manufacture,
                                      $where_in_depot,
                                      $no_use)
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL

        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO `helmets`(`type`, `brand`, `model`,  `size`, `price-category`, 
            `weight`, `serial-number`, `number-of-uses`, `private-number`, `description`, `year-of-manufacture`,  `where_in_depot`, `no-use`, `date-in-system`) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(4, $size, PDO::PARAM_INT);

            $stmt->bindParam(5, $price_category, PDO::PARAM_INT);

            $stmt->bindParam(6, $weight, PDO::PARAM_INT);

            $stmt->bindParam(7, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(8, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(9, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(10, $description, PDO::PARAM_STR);
            $stmt->bindParam(11, $year_of_manufacture, PDO::PARAM_STR,4);

            $stmt->bindParam(12, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(13, $no_use, PDO::PARAM_STR,1);
            $time = date('Y-m-d H:i:s');
            $stmt->bindParam(14, $time, PDO::PARAM_STR);


            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();

            //File management
            if ($lastInsertId>0)
            {
                $number_elements = count($_FILES['file']['name']);

                for ($i = 0; $i < $number_elements; $i = $i + 1) {
                    if ($_FILES['file']['name'][$i] != "") {
                        $temp_error = "";
                        $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                        $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                        $this->skiError .= $file_db->getControlErrorMessage();

                        //echo ($this->file_error);
                        if (!$this->skiError) {
                            $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                            $this->skiError .= $file_db->getSaveErrorMessage();
                        }

                    }
                }
            }

            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log

            */

            return $lastInsertId;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
        }

    }

    /* Update Helmets */
    public function updateHelmet(
        $id,
        $equipment_type,
        $type,
        $brand,
        $model,
        $size,
        $price_category,
        $weight,
        $serial_number,
        $number_of_uses,
        $private_number,
        $description,
        $year_of_manufacture,
        $where_in_depot,
        $no_use
    )
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE `helmets` SET `type`=?,`brand`=?,`model`=?, `size`=?, `price-category`=?,
            `weight`=?,`serial-number`=?,`number-of-uses`=?,`private-number`=?,`description`=?,
            `year-of-manufacture`=?,`where_in_depot`=?,`no-use`=?  WHERE `id`=?");


            // bind the paramaters
            $stmt->bindParam(1, $type, PDO::PARAM_INT);
            $stmt->bindParam(2, $brand, PDO::PARAM_INT);
            $stmt->bindParam(3, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(4, $size, PDO::PARAM_INT);
            $stmt->bindParam(5, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(6, $weight, PDO::PARAM_INT);
            $stmt->bindParam(7, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(8, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(9, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(10, $description, PDO::PARAM_STR);
            $stmt->bindParam(11, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(12, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(13, $no_use, PDO::PARAM_STR,1);
            $stmt->bindParam(14, $id, PDO::PARAM_INT);



            // execute the prepared statement
            $result=$stmt->execute();


            //File management

            //if delete only old files
            if ($_POST['delete_picture']==1)
            {
                $file_db_oldFiles = new  DBfileExtend($this->dataBaseObject, 'file',0, "file_objects");
                $file_db_oldFiles->deleteFileNew($id, $equipment_type, constant("PicFilePath"));
            }
            //save new uploads files
            $number_elements = count($_FILES['file']['name']);

            for ($i = 0; $i < $number_elements; $i = $i + 1) {
                if ($_FILES['file']['name'][$i] != "") {
                    $temp_error = "";
                    $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                    $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                    $this->skiError .= $file_db->getControlErrorMessage();

                    //echo ($this->file_error);
                    if (!$this->skiError) {
                        //first delete old pictures

                        if ($file_db->deleteFileNew($id, $equipment_type, constant("PicFilePath")) ) {
                            $file_db->saveFileDB($id, $equipment_type, constant("PicFilePath"));
                        }
                        $this->skiError .= $file_db->getSaveErrorMessage();
                    }

                }
            }


            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
            return false;
        }


    }

    //Delete Helmet
    public function deleteHelmet($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE helmets SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }



    /*Get all data about Other things*/
    public function getOthers($object_type)
    {
        $query="SELECT  others.id,  others.brand, dom_helmets_brands.name, others.model,  others.`price-category`, prices.name, prices.price, others.equipment_type,
                      others.weight, others.`serial-number`, others.`number-of-uses`,
                    others.`private-number`, others.description, others.`year-of-manufacture`, others.where_in_depot, others.`no-use`, others.`date-in-system`, file_objects.id, file_objects.file_size,
                    dom_rent_goods.name, dom_rent_goods.name_en, dom_rent_goods.name_de                     
            FROM `others`
            LEFT JOIN dom_helmets_brands ON  dom_helmets_brands.id = others.brand
            LEFT JOIN dom_rent_goods ON  dom_rent_goods.id = others.equipment_type
            LEFT JOIN prices ON  prices.id = others.`price-category`
            LEFT JOIN file_objects ON others.id=file_objects.object_id AND file_objects.object_type=others.equipment_type
            WHERE others.del='0'
            ORDER BY others.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->execute();

        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['brand'] = $row[1];
            $arr[$i]['brand_autocomplete'] = $row[2];
            $arr[$i]['model'] = $row[3];
            $arr[$i]['price-category'] = $row[4];
            $arr[$i]['price_name'] = $row[5];
            $arr[$i]['price_value'] = $row[6];
            $arr[$i]['equipment_type'] = $row[7];
            $arr[$i]['weight'] = $row[8];
            $arr[$i]['serial-number'] = $row[9];
            $arr[$i]['number-of-uses'] = $row[10];
            $arr[$i]['private-number'] = $row[11];
            $arr[$i]['description'] = $row[12];
            $arr[$i]['year-of-manufacture'] = $row[13];
            $arr[$i]['where_in_depot']= $row[14];
            if ($row[14] == 0 OR $row[14]==NULL) $arr[$i]['where_in_depot_autocomplete']="out of depot";
            else {
                $tempArr=$this->getAllDepotsRecordsJSON();
                $t=$row[14]-1;
                $arr[$i]['where_in_depot_autocomplete'] = $tempArr[$t]['label'];
            }
            $arr[$i]['no-use'] = $row[15];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[16]);
            $arr[$i]['file_objects_id'] = $row[17];
            $arr[$i]['file_length'] = $row[18];
            if ($row[17]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[17]."&l=".$row[18]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['name']=$row[19];
            $arr[$i]['name_en']=$row[20];
            $arr[$i]['name_de']=$row[21];
            $arr[$i]['array_id']=$i;

            $i++;

        }

        return $arr;
    }

    /*Insert new Others thing*/
    public function insertOthers ( $equipment_type,
                                  $brand,
                                  $model,
                                  $price_category,
                                  $weight,
                                  $serial_number,
                                  $number_of_uses,
                                  $private_number,
                                  $description,
                                  $year_of_manufacture,
                                  $where_in_depot,
                                  $no_use)
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
       if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO `others`(`brand`, `model`,  `price-category`,  `equipment_type`,
          `weight`, `serial-number`, `number-of-uses`, `private-number`, `description`, `year-of-manufacture`,  `where_in_depot`, `no-use`, `date-in-system`) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");

            // bind the paramaters

            $stmt->bindParam(1, $brand, PDO::PARAM_INT);
            $stmt->bindParam(2, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(3, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(4, $equipment_type, PDO::PARAM_INT);
            $stmt->bindParam(5, $weight, PDO::PARAM_INT);
            $stmt->bindParam(6, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(7, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(8, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(9, $description, PDO::PARAM_STR);
            $stmt->bindParam(10, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(11, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(12, $no_use, PDO::PARAM_STR,1);
            $time = date('Y-m-d H:i:s');
            $stmt->bindParam(13, $time, PDO::PARAM_STR);


            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();

            //File management
            if ($lastInsertId>0)
            {
                $number_elements = count($_FILES['file']['name']);

                for ($i = 0; $i < $number_elements; $i = $i + 1) {
                    if ($_FILES['file']['name'][$i] != "") {
                        $temp_error = "";
                        $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                        $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                        $this->skiError .= $file_db->getControlErrorMessage();

                        //echo ($this->file_error);
                        if (!$this->skiError) {
                            $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                            $this->skiError .= $file_db->getSaveErrorMessage();
                        }

                    }
                }
            }

            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log

            */

            return $lastInsertId;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
        }

    }

    /* Update Others */
    public function updateOthers(
        $id,
        $equipment_type,
        $brand,
        $model,
        $price_category,
        $weight,
        $serial_number,
        $number_of_uses,
        $private_number,
        $description,
        $year_of_manufacture,
        $where_in_depot,
        $no_use
    )
    {
        //Когато имаме integer  и mysql и имаме прана post променлива, която insert-ва в този integer
        // въпреки че POST-a е празен се записва 0, дори когато полето е Allow NULL и Default NULL. Затова
        //проверяваме дали е празно, ако е празно му даваме стойност NULL за да запише NULL
        if ($weight == "") $weight=NULL;
        if ($number_of_uses == "") $number_of_uses=NULL;
        if ($year_of_manufacture == "") $year_of_manufacture=NULL;


        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE `others` SET `brand`=?,`model`=?, `price-category`=?,
            `equipment_type`=?,
            `weight`=?,`serial-number`=?,`number-of-uses`=?,`private-number`=?,`description`=?,
            `year-of-manufacture`=?,`where_in_depot`=?,`no-use`=?  WHERE `id`=?");


            // bind the paramaters

            $stmt->bindParam(1, $brand, PDO::PARAM_INT);
            $stmt->bindParam(2, $model, PDO::PARAM_STR,250);
            $stmt->bindParam(3, $price_category, PDO::PARAM_INT);
            $stmt->bindParam(4, $equipment_type, PDO::PARAM_INT);
            $stmt->bindParam(5, $weight, PDO::PARAM_INT);
            $stmt->bindParam(6, $serial_number, PDO::PARAM_STR, 100);
            $stmt->bindParam(7, $number_of_uses, PDO::PARAM_INT);
            $stmt->bindParam(8, $private_number, PDO::PARAM_STR,10);
            $stmt->bindParam(9, $description, PDO::PARAM_STR);
            $stmt->bindParam(10, $year_of_manufacture, PDO::PARAM_STR,4);
            $stmt->bindParam(11, $where_in_depot, PDO::PARAM_INT);
            $stmt->bindParam(12, $no_use, PDO::PARAM_STR,1);
            $stmt->bindParam(13, $id, PDO::PARAM_INT);



            // execute the prepared statement
            $result=$stmt->execute();


            //File management

            //if delete only old files
            if ($_POST['delete_picture']==1)
            {
                $file_db_oldFiles = new  DBfileExtend($this->dataBaseObject, 'file',0, "file_objects");
                $file_db_oldFiles->deleteFileNew($id, $equipment_type, constant("PicFilePath"));
            }
            //save new uploads files
            $number_elements = count($_FILES['file']['name']);

            for ($i = 0; $i < $number_elements; $i = $i + 1) {
                if ($_FILES['file']['name'][$i] != "") {
                    $temp_error = "";
                    $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                    $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                    $this->skiError .= $file_db->getControlErrorMessage();

                    //echo ($this->file_error);
                    if (!$this->skiError) {
                        //first delete old pictures

                        if ($file_db->deleteFileNew($id, $equipment_type, constant("PicFilePath")) ) {
                            $file_db->saveFileDB($id, $equipment_type, constant("PicFilePath"));
                        }
                        $this->skiError .= $file_db->getSaveErrorMessage();
                    }

                }
            }


            /*
            $pdo_query=$stmt->queryString;
            $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


            $history = new  SQL_log_history($this->dataBaseObject);
            $query = $history->interpolateQuery($pdo_query, $arg_list);
            echo ($query);
            */

            //End of file management



            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($realname, $username, $password, $permission);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */

            return true;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
            return false;
        }


    }

    //Delete Others
    public function deleteOthers($id)
    {
        try {

            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("UPDATE others SET del='1' WHERE id=?");
            // bind the paramaters
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            // execute the prepared statement
            $stmt->execute();

            /*
            //system log
                    $pdo_query=$stmt->queryString;
                    $arg_list = array($id);

                    $history = new  SQL_log_history($this->dataBaseObject);
                    $query = $history->interpolateQuery($pdo_query, $arg_list);

                    $time = date('Y-m-d H:i:s');
                    $ip_real=$_SERVER['REMOTE_ADDR'];
                    $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                    $history->insertLog (3, $id, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
             //end of system log
            */


        } catch (PDOException $e) {
            echo $e->getMessage();
            return FALSE;
        }
        return true;
    }




    //----------------------------------
    // ORDERS
    //----------------------------------

 public function saveNewOrder ()
 {

     try {
         // prepare
         // prepare the SQL statement
         $stmt = $this->dataBaseObject->prepare("INSERT INTO `orders`(`order_id`, `date_in`, `regular_price`, `real_price`, `contract`, `from_date`, `to_date`,
        `person_first_name`, `person_last_name`, `person_id_num`, `person_doc_number`, `company`, `company_id`, `person_phone`, `person_email`,`note`,`order_json`) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

         // bind the paramaters

         $time = date('Y-m-d H:i:s');
         $stmt->bindParam(1, $_POST['update_id'], PDO::PARAM_INT);
         $stmt->bindParam(2, $time, PDO::PARAM_STR);
         $stmt->bindParam(3, $_POST['regular_price'], PDO::PARAM_STR,11);
         $stmt->bindParam(4, $_POST['real_price'], PDO::PARAM_STR,11);
         $stmt->bindParam(5, $_POST['contract'], PDO::PARAM_STR,30);
         $stmt->bindParam(6, $_POST['from_date'], PDO::PARAM_STR);
         $stmt->bindParam(7, $_POST['to_date'], PDO::PARAM_STR);
         $stmt->bindParam(8, $_POST['person_first_name'], PDO::PARAM_STR,100);
         $stmt->bindParam(9, $_POST['person_last_name'], PDO::PARAM_STR,100);
         $stmt->bindParam(10, $_POST['person_id_num'], PDO::PARAM_STR,100);
         $stmt->bindParam(11, $_POST['person_doc_number'], PDO::PARAM_STR,100);
         $stmt->bindParam(12, $_POST['company'], PDO::PARAM_STR,100);
         $stmt->bindParam(13, $_POST['company_id'], PDO::PARAM_STR,100);
         $stmt->bindParam(14, $_POST['person_phone'], PDO::PARAM_STR,100);
         $stmt->bindParam(15, $_POST['person_email'], PDO::PARAM_STR,100);
         $stmt->bindParam(16, $_POST['note'], PDO::PARAM_STR,100);
         $stmt->bindParam(17, $_POST['arrays'], PDO::PARAM_STR,100);


         // execute the prepared statement
         $stmt->execute();
         $lastInsertId=$this->dataBaseObject->lastInsertId();

         //Child of id column - same order multiple (like id) version
         //Когато се търси за order се търси в колоната order_id дъщерна колона на id
         //Когато правим update на order, не променяме вече съществуващия запис за този ордер, а записваме нов запис. В order_id записваме първото id при първия запис за този order
         //Така правим истори на промените, като валиден запис за order е последния.
         // При първи запис на order трябва да update-ним колоната `order_id с току що генерираното id , затова е и по-долния if
         if ($lastInsertId>0 and $_POST['update_id'] =="") {
             $stmt = $this->dataBaseObject->prepare("UPDATE orders SET `order_id`=$lastInsertId WHERE id=$lastInsertId");

             // execute the prepared statement
             $stmt->execute();
         }

         //File management
         /*
         if ($lastInsertId>0)
         {
             $number_elements = count($_FILES['file']['name']);

             for ($i = 0; $i < $number_elements; $i = $i + 1) {
                 if ($_FILES['file']['name'][$i] != "") {
                     $temp_error = "";
                     $file_db = new  DBfileExtend($this->dataBaseObject, 'file', $i, "file_objects");
                     $file_db->control(constant("FileSize"), constant("FileTypes")); // Вторият параметър 0  означава, че не се прави проверка по тип на файл => всякакви файлове са позволени.
                     $this->skiError .= $file_db->getControlErrorMessage();

                     //echo ($this->file_error);
                     if (!$this->skiError) {
                         $file_db->saveFileDB ($lastInsertId, $equipment_type,  constant("PicFilePath"));
                         $this->skiError .= $file_db->getSaveErrorMessage();
                     }

                 }
             }
         }
        */
         /*
         $pdo_query=$stmt->queryString;
         $arg_list = array($type, $brand, $model, $weight, $serial_number, $number_of_uses,$private_number, $description, $year_of_manufacture, $no_use, $time  );


         $history = new  SQL_log_history($this->dataBaseObject);
         $query = $history->interpolateQuery($pdo_query, $arg_list);
         echo ($query);
         */

         //End of file management



         /*
         //system log
                 $pdo_query=$stmt->queryString;
                 $arg_list = array($realname, $username, $password, $permission);

                 $history = new  SQL_log_history($this->dataBaseObject);
                 $query = $history->interpolateQuery($pdo_query, $arg_list);

                 $time = date('Y-m-d H:i:s');
                 $ip_real=$_SERVER['REMOTE_ADDR'];
                 $ip_private=$_SERVER['HTTP_X_FORWARDED_FOR'];

                 $history->insertLog (3, $lastInsertId, 0, $query, $time, $_SESSION['user'], $ip_real,$ip_private);
          //end of system log

         */

         return $lastInsertId;

     }

     catch(PDOException $e)
     {
         //echo $e->getMessage();
         $this->skiError="Error update row. Message:".$e->getMessage();
     }

 }

    public function saveOrderItem($order,$i,$type, $id,$from_date,$to_date)
    {
        try {
            // prepare
            // prepare the SQL statement
            $stmt = $this->dataBaseObject->prepare("INSERT INTO `orders_item`(`orders_id`, `packet_id`, `item_type`, `item_id`, 
           `from_date`, `to_date`) 
            VALUES (?,?,?,?,?,?)");

            // bind the paramaters


            $stmt->bindParam(1, $order, PDO::PARAM_INT);
            $stmt->bindParam(2, $i, PDO::PARAM_INT);
            $stmt->bindParam(3, $type, PDO::PARAM_INT);
            $stmt->bindParam(4, $id, PDO::PARAM_INT);
            $stmt->bindParam(5, $from_date, PDO::PARAM_STR);
            $stmt->bindParam(6, $to_date, PDO::PARAM_STR);



            // execute the prepared statement
            $stmt->execute();
            $lastInsertId=$this->dataBaseObject->lastInsertId();


            return $lastInsertId;

        }

        catch(PDOException $e)
        {
            //echo $e->getMessage();
            $this->skiError="Error update row. Message:".$e->getMessage();
        }
    }

    /*Get all data about Order things*/
    public function getOrder($order_number)
    {

        $stmt = $this->dataBaseObject->prepare("SELECT `id`,  `date_in`, `regular_price`, `real_price`, `contract`, `from_date`, `to_date`, `person_first_name`, 
       `person_last_name`, `person_id_num`, `person_doc_number`, `company`, `company_id`,`person_phone`,`person_email`, `note`, `order_json` 
         FROM `orders` WHERE order_id = ?  ORDER BY id DESC LIMIT 1");

        $stmt->bindParam(1, $order_number, PDO::PARAM_INT);

        $stmt->execute();

        $arr = array();

        foreach ($stmt as $row) {
            $arr['update_id']=$row[0];
            $arr['date_in']=$row[1];
            $arr['regular_price'] = $row[2];
            $arr['real_price'] = $row[3];
            $arr['contract'] = $row[4];
            $arr['from_date'] = $row[5];
            $arr['to_date'] = $row[6];
            $arr['person_first_name'] = $row[7];
            $arr['person_last_name'] = $row[8];
            $arr['person_id_num'] = $row[9];
            $arr['person_doc_number'] = $row[10];
            $arr['company'] = $row[11];
            $arr['company_id'] = $row[12];
            $arr['person_phone'] = $row[13];
            $arr['person_email'] = $row[14];
            $arr['note'] = $row[15];
            $arr['order_json']= $row[16];

        }

        return $arr;
    }

    public function getOrderJSON($arr)
    {

          //  $js="\"update_id\"=\"$arr['id']\",\"regular_price\"=\"$arr['regular_price']\",\"real_price\"=\"$arr['real_price']\",\"contract\"=\"$arr['contract']\",\"from_date\"=\"$arr['from_date']\",\"to_date\"=\"$arr['to_date']\","person_first_name"="arr['person_first_name']\"";
            
           
        $jsn=json_encode($arr);


        return $jsn;
    }

    public function getSkiByID($id, $object_type)
    {
        $query="SELECT  ski.id, ski.type, dom_ski_type.name, ski.brand, dom_ski_brands.name, ski.model, ski.gender, dom_ski_gender.name, ski.`price-category`, prices.name, prices.price, ski.`binding-id`, ski.lengths, 
                    ski.`sidecut-top`, ski.`sidecut-weist`, ski.`sidecut-tail`, ski.radius, ski.weight, ski.ability, dom_ski_ability.name, ski.`serial-number`, ski.`number-of-uses`,
                    ski.`private-number`, ski.description, ski.`year-of-manufacture`, ski.in_depot, ski.where_in_depot, ski.`no-use`, ski.`date-in-system`, file_objects.id, file_objects.file_size
                      
            FROM `ski`
            LEFT JOIN dom_ski_type ON dom_ski_type.id = ski.type
            LEFT JOIN dom_ski_brands ON  dom_ski_brands.id = ski.brand
            LEFT JOIN dom_ski_gender ON  dom_ski_gender.id = ski.gender
            LEFT JOIN prices ON  prices.id = ski.`price-category`
            LEFT JOIN dom_ski_ability ON  dom_ski_ability.id = ski.ability 
            LEFT JOIN file_objects ON ski.id=file_objects.object_id AND file_objects.object_type=1
            WHERE ski.del='0' AND ski.id=?
            ORDER BY ski.id DESC";

        $stmt = $this->dataBaseObject->prepare($query);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);

        $stmt->execute();


        $arr = array();
        $i=0;
        foreach ($stmt as $row) {
            $arr[$i]['id']=$row[0];
            $arr[$i]['number']=$this->buildItemNumber ($object_type,$row[0],$_SESSION['company']);
            $arr[$i]['type'] = $row[1];
            $arr[$i]['type_name'] = $row[2];
            $arr[$i]['brand'] = $row[3];
            $arr[$i]['brand_autocomplete'] = $row[4];
            $arr[$i]['model'] = $row[5];
            $arr[$i]['gender'] = $row[6];
            $arr[$i]['gender_name'] = $row[7];
            $arr[$i]['price-category'] = $row[8];
            $arr[$i]['price_name'] = $row[9];
            $arr[$i]['price_value'] = $row[10];
            $arr[$i]['binding-id'] = $row[11];
            $arr[$i]['binding_number']=$this->buildItemNumber (2,$row[11],$_SESSION['company']);
            $arr[$i]['lengths'] = $row[12];

            $arr[$i]['sidecut-top'] = $row[13];
            $arr[$i]['sidecut-weist'] = $row[14];
            $arr[$i]['sidecut-tail'] = $row[15];
            $arr[$i]['radius'] = $row[16];
            $arr[$i]['weight'] = $row[17];
            $arr[$i]['ability'] = $row[18];
            $arr[$i]['ability_name'] = $row[19];
            $arr[$i]['serial-number'] = $row[20];
            $arr[$i]['number-of-uses'] = $row[21];

            $arr[$i]['private-number'] = $row[22];
            $arr[$i]['description'] = $row[23];
            $arr[$i]['year-of-manufacture'] = $row[24];
            $arr[$i]['in_depot'] = $row[25];
            $arr[$i]['where_in_depot']= $row[26];

            if ($row[26] == 0 OR $row[26]==NULL) $arr[$i]['where_in_depot_autocomplete']="out of depot";
            else {
                $tempArr=$this->getAllDepotsRecordsJSON();
                $t=$row[26]-1;
                $arr[$i]['where_in_depot_autocomplete'] = $tempArr[$t]['label'];
            }

            $arr[$i]['no-use'] = $row[27];
            $arr[$i]['date-in-system'] = Common::convertTimeToBgFormat($row[28]);
            $arr[$i]['file_objects_id'] = $row[29];
            $arr[$i]['file_length'] = $row[30];
            if ($row[29]>0) $arr[$i]['image_html'] = "<div class='image_container'><img src=\"pic.php?id=".$row[29]."&l=".$row[30]."\" ></div>";
            else $arr[$i]['image_html']="";
            $arr[$i]['array_id']=$i;
            $arr[$i]['goods_type']=1;

            $i++;

        }

        return $arr;
    }

    public function skiUpdateDepot ($goods_type, $id, $select)
       {
           switch ($goods_type) {
               case 1:
                   $table="ski";
                   break;
               case 2:
                   $table="binding";
                   break;
               case 3:
                   $table="boots";
                   break;
               case 4:
                   $table="snowboards";
                   break;
               case 5:
                   $table="pole";
                   break;
               case 6:
                   $table="helmets";
                   break;
               case 8:
                   $table="others";
                   break;
               case 9:
                   $table="others";
                   break;
               case 10:
                   $table="others";
                   break;
           }


           try {
               // prepare
               // prepare the SQL statement
               $stmt = $this->dataBaseObject->prepare("UPDATE $table SET `where_in_depot`=?  WHERE `id`=?");


               // bind the paramaters
               $stmt->bindParam(1, $select, PDO::PARAM_INT);
               $stmt->bindParam(2, $id, PDO::PARAM_INT);

               // execute the prepared statement
               $result=$stmt->execute();

               return true;

           }

           catch(PDOException $e)
           {
               //echo $e->getMessage();
               $this->skiError="Error update row. Message:".$e->getMessage();
               return false;
           }

       }

}
