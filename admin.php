<?php
/**
 * Created by PhpStorm.
 * User: rashev
 * Date: 11/30/2017
 * Time: 12:09 PM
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



require_once ('class/User.php');
$user = new SkiUser($DBH, SALT_LENGTH);

switch ($language) {
    case 'bg':
        $lang[0]="Ski rental software" ;
        $lang[1]="Внимание!";
        $lang[2]="Добавяне на нов администратор";
        $lang[3]="Потребителско име";
        $lang[4]="Парола";
        $lang[5]="Повтори паролата";
        $lang[6]="Реално име";
        $lang[7]="Права за достъп";
        $lang[8]="Добави";
        $lang[9]="Паролата трябва да е минимум 10 символа. Да съдържа поне една главна, една малка буква и една цифра!";
        $lang[10]="Полета за реалното и потребителско име и парола са задължителни!";
        $lang[11]="Паролата трябва да е най-малко 10 символа!";
        $lang[12]="Паролата трябва да е не по-голяма от 50 символа!";
        $lang[13]="Въведените две стойности в полетата за парола са различни!";
        $lang[14]="Внимание!";
        $lang[15]="В системата има или е имало потребител с  име:";
        $lang[16]="Нов потребител не е създаден.";
        $lang[17]="Редакция";
        $lang[18]="Изтриване";
        $lang[19]="Отказ";
        $lang[20]="Да се изтрие ли от ситемата потребител:";

        break;
    case 'de':
        $lang[0]="Ski rental software" ;
        $lang[1]="Achtung!";
        $lang[2]="Fügen einen neuen Systembenutzer hinzu";
        $lang[3]="Systembenutzername (login)";
        $lang[4]="Passwort";
        $lang[5]="Bestätige das Passwort";
        $lang[6]="Echter Name";
        $lang[7]="Zugriffsrechte und Berechtigungen";
        $lang[8]="Neuen Benutzer hinzufügen";
        $lang[9]="Das Passwort muss mindestens 10 Zeichen lang sein. Enthält mindestens ein Großbuchstabe, ein Kleinbuchstabe und eine Ziffer!";
        $lang[10]="Passwortfelder und Benutzerfelder sind erforderlich!";
        $lang[11]="Das Passwort muss mindestens 10 Zeichen lang sein!";
        $lang[12]="Das Passwort darf nicht länger als 50 Zeichen sein!";
        $lang[13]="Die beiden in den Passwortfeldern eingetragenen Werte sind unterschiedlich!";
        $lang[14]="Achtung!";
        $lang[15]="Im System hat oder hatte bereits einen Benutzer benannt: ";
        $lang[16]="Neuer Benutzer wurde nicht erstellt.";
        $lang[17]="Bearbeiten";
        $lang[18]="Löschen";
        $lang[19]="Nein";
        $lang[20]="Systembenutzer löschen:";

        break;
    default:
        $lang[0]="Ski rental software" ;
        $lang[1]="Warning!";
        $lang[2]="Add new system user";
        $lang[3]="System user name";
        $lang[4]="Password";
        $lang[5]="Confirm password";
        $lang[6]="Realname";
        $lang[7]="Access rights and permission";
        $lang[8]="Add new user";
        $lang[9]="The password must be at least 10 characters long. Contain at least one capital, one lowercase and one digit!";
        $lang[10]="Passwords and username fields are required!";
        $lang[11]="The password must be at least 10 characters long!";
        $lang[12]="The password must be no more than 50 characters!";
        $lang[13]="The two values entered in the password fields are different!";
        $lang[14]="Warning!";
        $lang[15]="The system already has or has had a user named";
        $lang[16]="New user is not created.";
        $lang[17]="Editing";
        $lang[18]="Delete";
        $lang[19]="Cancel";
        $lang[20]="Delete system user:";

}

//Помощтна Функция нужна за определяне на достъпа до системата. Ако има избран ресурс, който е дъщерен, функцията дава права и върху родителския ресурс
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

//Insert new admin in system
if($_POST['password1'] AND $_POST['realname1'] AND $_POST['username1'] AND $_POST['password'])
{
    //Is there in DB a user with such a username already for this company?
    $double_user_error=$user->isUserExist($_POST['username1'], $_SESSION['company']);

    //The passwords dont match
    if ($password1!=$password)
    {
        $incorect_password=TRUE;
    };

    //The password length has not been reached
    if (strlen($_POST['password1'])<10)
    {
        $pass_length=TRUE;
    };

    if (!$double_user_error AND !$incorect_password AND !$pass_length) // Here insert in DB new user - all security condition are o.k.
    {
        $permission=0;

        // Defining access to the system
        $resourc=$user->getAllResources();
        for ($z = 0; $z < count($resourc[id]); $z++)
        {
            $temp_post=$resourc[id][$z];
            if ($_POST[$temp_post]==$resourc[id][$z]) // Check whether the resource is  checked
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




        $last_id=$user->addUser ($_POST['realname1'], $_POST['username1'], $_POST['password1'], $permission, $_SESSION['company']);

        $parameters=$_POST['username1'];
        $simpleLog -> logDescription ($liID,$_SESSION['id'], 3, $parameters, $last_id); //3- Add new user
    };
}


//Delete admin
if($_GET['ident']!="")
{
    if ($user->deleteUser($_GET['ident']))
        {
            $user_info=$user->user_fullinfo_by_id($_GET['ident']);
            $parameters = $user_info[username]." (".$user_info[realname].")";
            $simpleLog->logDescription($liID, $_SESSION['id'], 4, $parameters, $_GET['ident']); //4- Delete user
        }
}

//Функция за визуализиране на дъщерните права в системата
function thread($id_arr, $name_arr, $inheriting_arr, $z)
{
    $i=count($id_arr);
    for ($y = 0; $y < $i; $y++)
    {

        if ($inheriting_arr[$y]==$z)
        {
            echo ("<p class='permission-row-second'><input type=\"checkbox\" name=\"$id_arr[$y]\" value=\"$id_arr[$y]\" ><span class=\"baseText3\">$name_arr[$y]</span></p>\n");
            thread($id_arr, $name_arr, $inheriting_arr, $id_arr[$y]);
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

    <script type="text/javascript">
        var reWhitespace = /^\s+$/


        // Check whether string s is empty
        function isEmpty(s)
        {   return ((s == null) || (s.length == 0))
        }

        function isWhitespace (s)
        {   // Is s empty?
            return (isEmpty(s) || reWhitespace.test(s));
        }




    </script>

    <script>

        $(function() {

            includeCSSFile ( 'css.php' );
            $( "#profile_upload" ).submit(function( event ) {

                var alert_err=''
                x=document.profile_upload
                new_f_pass=x.password.value
                new_f_pass1=x.password1.value

                if (isWhitespace(new_f_pass)||isWhitespace(new_f_pass1))
                {
                    alert_err=alert_err+'<?=$lang[10]?>\r'
                }

                if (new_f_pass.length<10 || new_f_pass1.length<10)
                {
                    alert_err=alert_err+'<?=$lang[11]?>\r'
                }
                if (new_f_pass.length>50 || new_f_pass1.length>50)
                {
                    alert_err=alert_err+'<?=$lang[12]?>\r'
                }
                if(!(new_f_pass==new_f_pass1))
                {
                    alert_err=alert_err+'<?=$lang[13]?>\r'
                }

                if (alert_err!='')
                {
                    event.preventDefault();
                    alertWindow("dialog-confirm", alert_err);

                }


            });

            $( ".del" ).click( function( event ) {
                event.preventDefault();
                var targetUrl = $(this).attr("href");
                var name = $(this).attr("data");

                $('#message1').text(name)


                $( "#dialog-confirm1" ).dialog({
                    minWidth: 600,
                    minHeight: 'auto',
                    modal: true,
                    classes: {
                        "ui-dialog": "custom-ui-widget-warning",
                        "ui-dialog-titlebar": "custom-ui-widget-header-warning",
                        "ui-dialog-title":"custom-ui-dialog-title",
                        "ui-dialog-buttonpane":"custom-ui-dialog-buttonpane"
                    },
                    buttons: {
                        "<?=$lang[18]?>": function() {
                            $( this ).dialog( "close" );
                            window.location.href = targetUrl;
                            return
                        },
                        "<?=$lang[19]?>": function() {
                            $( this ).dialog( "close" );

                        }
                       }
                });

            })


            var alertWindow = function($element, $mess) {
                $('#message').text($mess);
                $( "#"+$element ).dialog({
                    minWidth: 600,
                    minHeight: 'auto',
                    modal: true,
                    classes: {
                        "ui-dialog": "custom-ui-widget-warning",
                        "ui-dialog-titlebar": "custom-ui-widget-header-warning",
                        "ui-dialog-title":"custom-ui-dialog-title"
                    }
                });
            }

        });

    </script>



</head>

<body>

<div id="container">
    <?php require_once"header.php" ?>


    <div id="body">



    <div id="dialog-confirm1" title="<?=$lang[1]?>" style="display: none">
        <p> <?=$lang[20]?><span id="message1"></span> ?</p>
    </div>


    <div id="main-admin">

        <div id="tbl_left">
            <table  align="center">
                <tr bgcolor="#C6C6C6"><td align="center"><span class="baseText1"><?=$lang[3]?></span></td><td align="center"><span class="baseText1"><?=$lang[6]?></span></td><!-- <td class="baseText1">Статистика</td> --><td class="baseText1"><?=$lang[4]?></td><td class="baseText1"><?=$lang[17]?></td><td class="baseText1"><?=$lang[18]?></td></tr>
                <?php
                if ($double_user_error) echo(" <p class=\"baseText1red pWarn\">$lang[15]".$_POST['username1']."!</p> <p class=\"baseText1red\">$lang[16]</p> </span> ");
                if ($pass_length) echo(" <p class=\"baseText1red pWarn\">$lang[11]</p> <p class=\"baseText1red\">$lang[16]</p> </span>");
                if ($incorect_password) echo(" <p class=\"baseText1red pWarn\">$lang[13]</p> <p class=\"baseText1red\">$lang[16]</p> </span>");

                $allUsers=$user->getAllUsers();

                for($i=0;$i<count($allUsers[id]); $i++)
                {
                    echo("<tr>");

                    echo("<td  align=\"center\"><span class=\"baseText1\">".$allUsers[username][$i]."</span></td>");
                    echo("<td  align=\"center\"><span class=\"baseText1\">".$allUsers[realname][$i]."</span></td>");
                  //  echo("<td  align=\"center\"><span class=\"baseText1\"><a href=\"admin_statistic.php?id=".$allUsers[id][$i]."\">Статистика</a></span></td>");
                    echo("<td  align=\"center\"><span class=\"baseText5\"><a href=\"admin_change_password.php?id=".$allUsers[id][$i]."\">$lang[4]</a></span></td>");
                    if ($allUsers[username][$i]!="admin") {echo("<td  align=\"center\"><span class=\"baseText6 \"><a href=\"admin_edit.php?id=".$allUsers[id][$i]."\">$lang[17]</a></span></td>");}else{ echo("<td  align=\"center\"> &nbsp;&nbsp;</td>");}
                    if ($allUsers[username][$i]!="admin") {echo("<td  align=\"center\"><span class=\"baseText4\"><a href=\"admin.php?ident=".$allUsers[id][$i]."\" class=\"del\" data=\"".$allUsers[username][$i]."\">$lang[18]</a></span></td>");}else{ echo("<td  align=\"center\"> &nbsp;&nbsp;</td>");}
                    echo("</tr>");
                };

                ?>
            </table>
        </div>

        <div id="tbl_right">

            <div id="dialog-confirm" title="<?=$lang[1]?>" style="display: none">
                <p><span style="float:left; margin:2px 7px 10px 0;"></span><span id="message"></span></p>
            </div>

            <table align="center" rules="rows">
                <form name="profile_upload" id="profile_upload" action="admin.php" method="POST">
                    <tr>
                        <td colspan="2" bgcolor="#C6C6C6"><span class="baseText1"><?=$lang[2]?></span></td>
                    </tr>

                    <tr>
                        <td align="right"><span class="baseText1"><?=$lang[3]?>:</span></td><td><input type="text" size="19" name="username1" maxlength="30" class="main-input" required></td>
                    </tr>
                    <tr>
                        <td align="right"><span class="baseText1"><?=$lang[4]?>:</span></td><td><input type="password" size="19" name="password1" class="main-input" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{10,}" required title="<?=$lang[9]?>"></td>
                    </tr>

                    <tr>
                        <td align="right"><span class="baseText1"><?=$lang[5]?>:</span></td><td><input type="password" size="19"  name="password" class="main-input" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{10,}" required title="<?=$lang[9]?>" ></td>
                    </tr>
                    <tr>
                        <td align="right"><span class="baseText1"><?=$lang[6]?>:</span></td><td><input type="text" size="19" name="realname1" maxlength="51" required class="main-input"></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table id="tbl_in" rules="none" style="border: none">
                                <tr>
                                    <td  align="center"><span class="baseText1"><?=$lang[7]?></span></td>
                                </tr>

                                <tr>
                                    <td  align="left">

                                        <?php
                                        $resources=$user->getAllResources();
                                        $i=0;

                                        switch ($language) {
                                            case 'en':
                                                $resources[name]=$resources[name_en];
                                                break;
                                            case 'de':
                                                $resources[name]=$resources[name_de];
                                        }

                                        for($i=0;$i<count($resources[id]);$i++)
                                        {

                                            if ($resources[inheriting][$i]==0)
                                            {
                                                if ($i==12) $checked="checked";  //$resources[name][12]=="Профил"
                                                echo ("<p class='permission-row'><input type=\"checkbox\" name=\"".$resources[id][$i]."\" value=\"".$resources[id][$i]."\" $checked><span class=\"baseText2\">".$resources[name][$i]."</span></p>\n");
                                                thread($resources[id], $resources[name], $resources[inheriting], $resources[id][$i]);
                                                $checked="";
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
                            <input type="submit" name="submit" value="<?=$lang[8]?>">
                        </td>
                    </tr>
                </form>
            </table>
        </div>

    </div>


     </div>



<div id="footer">
    <?php require_once"footer.php" ?>
</div>

</div>

</body>
</html>