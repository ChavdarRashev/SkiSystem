<?php
/**
 * Created by PhpStorm.
 * User: Rashev
 * Date: 16.12.2017 г.
 * Time: 10:51
 */

require_once "set/incfp.php"; //All pages variable
require_once "set/db.php";   //DB connect  only for main DB


$permission=$_SESSION['permission'];
$k=2048&$permission;
if ($k==0)
{
    // if don't permission, invoke error handler
    header("Location: logout.php");
    exit();
};

if ((!$_GET[id]) AND (!$_POST[update_user]))
{
    // if session check fails, invoke error handler
    header("Location: index.php");
    exit();
};


switch ($language) {
    case 'bg':
        $lang[0]="Ski rental software" ;
        $lang[1]="Промяна на правата за потребител";
        $lang[2]="Успешен запис.";
        $lang[3]="Редактиране на администратор";
        $lang[4]="Потребителско име";
        $lang[5]="Реално име";
        $lang[6]="Права за достъп";
        $lang[7]="Запис";
        break;
    case 'de':
        $lang[0]="Ski rental software" ;
        $lang[1]="Ändern Sie Benutzerrechte";
        $lang[2]="Erfolgreiche Aufzeichnung.";
        $lang[3]="Systembenutzer bearbeiten";
        $lang[4]="Systembenutzername (login)";
        $lang[5]="Echter Name";
        $lang[6]="Zugriffsrechte und Berechtigungen";
        $lang[7]="Speichern";
        break;
    default:
        $lang[0]="Ski rental software" ;
        $lang[1]="Change User Rights";
        $lang[2]="Successful record.";
        $lang[3]="Edit system user";
        $lang[4]="System user name";
        $lang[5]="Realname";
        $lang[6]="Access rights and permission";
        $lang[7]="Save";


}



require_once ('class/User.php');
$user = new SkiUser($DBH, SALT_LENGTH);

if ($_POST[update_user]) $user_id=$_POST[update_user];
else $user_id=$_GET[id];

$user_info=$user->user_fullinfo_by_id($user_id);

function thread_parent($id_arr, $inheriting_arr, $z)
{
    $zz=$z-1;

    if ($_POST[$z]=="")   // Само ако родителския интерфейс не е чекнат !
    {

        $exponent=$z-1;
        $temp=pow(2,$exponent);



        if ($inheriting_arr[$zz]!=0)
        {
            $permission=$temp+thread_parent($id_arr, $inheriting_arr, $inheriting_arr[$zz]);
        }
        else
        {
            $permission=$temp;
        }

    }

    return $permission ;
};

if ($_POST[update_user] AND strlen($_POST[realname1])>2)
{
    //var_dump($_POST);
    //UPDATE на данните
    $permission=0;

    // Определяне на достъпа до системата
    $resourc=$user->getAllResources();
    for ($z = 0; $z < count($resourc[id]); $z++)
    {
        $temp_post=$resourc[id][$z];
        if ($_POST[$temp_post]==$resourc[id][$z]) // Проверка съответния ресурс дали е избран
        {
            $exponent=$resourc[id][$z]-1;
            $temp=pow(2,$exponent);
            $permission=$permission+$temp;


            if ($resourc[inheriting][$z]!=0)
            {
                $permission_parent=thread_parent($resourc[id], $resourc[inheriting], $resourc[inheriting][$z]);
                $permission=$permission+$permission_parent;
            }

        }
    }




    if ($user->user_update_info ($_POST[update_user], $_POST['realname1'], $permission))
    {
        $parameters = $user_info[username]." (".$user_info[realname].")";
        $simpleLog->logDescription($liID, $_SESSION['id'], 6, $parameters, $_POST[update_user]); //6- Edit user
    }

};







//Функция за визуализиране на дъщерните права в системата
function thread_read($id_arr, $name_arr, $inheriting_arr, $z, $permission)
{
    $i=count($id_arr);
    for ($y = 0; $y < $i; $y++)
    {

        if ($inheriting_arr[$y]==$z)
        {
            $exponent=$id_arr[$y]-1;
            $temp=pow(2,$exponent);
            $v=$temp&$permission;
            if ($v!=0)
            {
                echo ("&nbsp;&nbsp;&nbsp;&nbsp;<input type=\"checkbox\" name=\"$id_arr[$y]\" value=\"$id_arr[$y]\" checked><span class=\"baseText3\">$name_arr[$y]</span><br />\n");
                thread_read($id_arr, $name_arr, $inheriting_arr, $id_arr[$y], $permission);
            }
            else
            {
                echo ("&nbsp;&nbsp;&nbsp;&nbsp;<input type=\"checkbox\" name=\"$id_arr[$y]\" value=\"$id_arr[$y]\" ><span class=\"baseText3\">$name_arr[$y]</span><br />\n");
                thread_read($id_arr, $name_arr, $inheriting_arr, $id_arr[$y], $permission);
            }

        }
    }
    return  ;
};

$charset = "UTF-8";
$mime = "text/html";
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

    <style>
        .ui-widget.ui-widget-content {
            border: 1px solid #949191;
        }
    </style>

</head>

<body>
<div id="container">
    <?php require_once"header.php" ?>

    <div id="body">


        <h3 class="change_pass_title"><?=$lang[1]?>: <span class="green-name"><?=$user_info[username]?> ( <?=$user_info[realname]?>)</span></h3>

        <?php
        if ($new_pass_mess)  echo("<p class=\"confirm_mess\"><?=$lang[2]?></p>") ;
        ?>

        <div id="tbl">
            <form name="profile_upload" id="profile_upload" action="admin_edit.php" method="POST">
                <input type="hidden" name="update_user" value="<?=$user_id?>"/>
                <table rules="rows">

                    <tr>
                        <td colspan="2" bgcolor="#C6C6C6"><span class="baseText1"><?=$lang[3]?></span></td>
                    </tr>

                    <tr>
                        <td align="right"><span class="baseText1"><?=$lang[4]?></span></td><td><?=$user_info[username]?></td>
                    </tr>

                    <tr>
                        <td align="right"><span class="baseText1"><?=$lang[5]?></span></td><td><input type="text" size="19" name="realname1" maxlength="51" required value="<?=$user_info[realname]?>"></td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <table id="tbl_in" rules="none" style="border: none">
                                <tr>
                                    <td  align="center"><span class="baseText1"><?=lang[6]?></span></td>
                                </tr>

                                <tr>
                                    <td  align="left">

                                        <?php
                                        $resources=$user->getAllResources();

                                        switch ($language) {
                                            case 'en':
                                                $resources[name]=$resources[name_en];
                                                break;
                                            case 'de':
                                                $resources[name]=$resources[name_de];
                                        }

                                        $i=0;
                                        for($i=0;$i<count($resources[id]);$i++)
                                        {

                                            if ($resources[inheriting][$i]==0)
                                            {
                                                if ($i==12) $checked="checked";  //$resources[name][12]=="Профил"
                                                $exponent=$resources[id][$i]-1;
                                                $temp=pow(2,$exponent);
                                                $z=$temp&$user_info[permission];

                                                if ($z!=0)
                                                {
                                                    echo ("<input type=\"checkbox\" name=\"".$resources[id][$i]."\" value=\"".$resources[id][$i]."\" checked><span class=\"baseText2\">".$resources[name][$i]."</span><br />\n");
                                                    thread_read($resources[id], $resources[name], $resources[inheriting], $resources[id][$i], $user_info[permission]);
                                                }
                                                else
                                                {
                                                    echo ("<input type=\"checkbox\" name=\"".$resources[id][$i]."\" value=\"".$resources[id][$i]."\" ><span class=\"baseText2\">".$resources[name][$i]."</span><br />\n");
                                                    thread_read($resources[id], $resources[name], $resources[inheriting], $resources[id][$i], $user_info[permission]);
                                                }

                                            }


                                        }

                                        ?>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" name="submit" value="<?=$lang[7]?>">
                        </td>
                    </tr>

                </table>
            </form>
        </div>

    </div>



    <div id="footer">
        <?php require_once"footer.php" ?>
    </div>

</div>


</body>
</html>