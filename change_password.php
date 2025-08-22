<?php
require_once "set/incfp.php"; //All pages variable
require_once "set/db.php";   //DB connect


$permission=$_SESSION['permission'];

// permission check
$k=4096&$permission;
if ($k==0)
{
    // if don't permission, invoke error handler
    header("Location: logout.php");
    exit();
};

//end of permission check

//page lang settings

switch ($language) {
    case 'bg':
        $lang[0]="Ski rental software" ;
        $lang[1]="Паролата е променена успешно.";
        $lang[2]="Промяна на паролата за потребител";
        $lang[3]="Нова парола";
        $lang[4]="Потвърди паролата";
        $lang[5]="Промени";
        $lang[6]="Паролата трябва да е минимум 10 символа. Да съдържа поне една главна, една малка буква и една цифра!";
        $lang[7]="Полета за парола са задължителни!";
        $lang[8]="Паролата трябва да е най-малко 10 символа!";
        $lang[9]="Паролата трябва да е не по-голяма от 50 символа!";
        $lang[10]="Въведените две стойности в полетата за парола са различни!";
        $lang[11]="Внимание!";
        $lang[12]="Език на системата";
        break;
    case 'de':
        $lang[0]="Ski rental software" ;
        $lang[1]="Das Passwort wurde erfolgreich geändert.";
        $lang[2]="Passwortänderung für Benutzer";
        $lang[3]="Neues Passwort";
        $lang[4]="Bestätige das Passwort";
        $lang[5]="Ändern";
        $lang[6]="Das Passwort muss mindestens 10 Zeichen lang sein. Enthält mindestens ein Großbuchstabe, ein Kleinbuchstabe und eine Ziffer!";
        $lang[7]="Passwortfelder sind erforderlich!";
        $lang[8]="Das Passwort muss mindestens 10 Zeichen lang sein!";
        $lang[9]="Das Passwort darf nicht länger als 50 Zeichen sein!";
        $lang[10]="Die beiden in den Passwortfeldern eingetragenen Werte sind unterschiedlich!";
        $lang[11]="Achtung!";
        $lang[12]="Systemsprache";
        break;
    default:
        $lang[0]="Ski rental software" ;
        $lang[1]="Password changed successfully." ;
        $lang[2]="Password change for user";
        $lang[3]="New password";
        $lang[4]="Confirm password";
        $lang[5]="Change";
        $lang[6]="The password must be at least 10 characters long. Contain at least one capital, one lowercase and one digit!";
        $lang[7]="Password fields are required!";
        $lang[8]="The password must be at least 10 characters long!";
        $lang[9]="The password must be no more than 50 characters!";
        $lang[10]="The two values entered in the password fields are different!";
        $lang[11]="Warning!";
        $lang[12]="System language";

}

//end of page lang settings


require_once ('class/User.php');
$user = new User($DBH, SALT_LENGTH);

$user_id=$_SESSION['id'];

$user_info=$user->user_fullinfo_by_id($user_id);

if (strlen($_POST[password1])>9)
{

    if ($user->newPass($_POST[update_user],$_POST[password1]))
    {
        $new_pass_mess=$lang[1];
        $parameters = $user_info[username]." (".$user_info[realname].")";
        $simpleLog->logDescription($liID, $_SESSION['id'], 5, $parameters,$_POST[update_user] ); //5- Change password

    }

}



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
            $("#changepass").submit(function( event ) {


                var alert_err=''
                x=document.changepass
                new_f_pass=x.password.value
                new_f_pass1=x.password1.value

                if (isWhitespace(new_f_pass)||isWhitespace(new_f_pass1))
                {
                    alert_err=alert_err+'<?=$lang[7]?>\r'
                }

                if (new_f_pass.length<10 || new_f_pass1.length<10)
                {
                    alert_err=alert_err+'<?=$lang[8]?>\r'
                }
                if (new_f_pass.length>50 || new_f_pass1.length>50)
                {
                    alert_err=alert_err+'<?=$lang[9]?>\r'
                }
                if(!(new_f_pass==new_f_pass1))
                {
                    alert_err=alert_err+'<?=$lang[10]?>\r'
                }

                if (alert_err!='')
                {
                    alertWindow("dialog-confirm", alert_err);
                    event.preventDefault();
                }

                    return;
            });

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
                    },
                    position: {
                                 my: "left top",
                                 at: "left top",
                                 of: "#changepass"
                             }
                });
            }


            $( ".show-text" ).mousedown(function() {
                $('#password1').attr('type', 'text');
                $('#password').attr('type', 'text');
            })

            $( ".show-text" ).mouseup(function() {
                $('#password1').attr('type', 'password');
                $('#password').attr('type', 'password');
            })



        });

    </script>

</head>

<body>
<div id="container">
    <?php require_once"header.php" ?>


    <div id="body">

            <div id="dialog-confirm" title="<?=$lang[11]?>" style="display: none">
                <p><span style="float:left; margin:2px 7px 10px 0;"></span><span id="message"></span></p>
            </div>


        <script>

            $(function() {
                $(':radio[name="language"]').change(function(){
                    var language = $(this).filter(':checked').val();
                    $.ajax({
                        type: 'POST',
                        // make sure you respect the same origin policy with this url:
                        // http://en.wikipedia.org/wiki/Same_origin_policy
                        url: 'language_change_ajax.php',
                        data: {
                            'language': language
                        },
                        success: function(){
                            location.reload();
                        }
                    });
                    });
                })
         </script>

        <div class="basic-form form1" id="language-form">
            <h3 class="change_pass_title"><span><?=$lang[12]?></span></h3>
            <form action="#"  id="changelang" name="changelang">
                <input type="hidden" name="update_user" value="<?=$user_id?>"/>

                <input type="radio" name="language" value="de" <?php if($_SESSION['language']=="de") echo("checked");?> > Deutsch
                <input type="radio" name="language" value="en" class="radio-button" <?php if($_SESSION['language']=="en") echo("checked");?>> English
                <input type="radio" name="language" value="bg" class="radio-button" <?php if($_SESSION['language']=="bg") echo("checked");?>> Български

            </form>
        </div>


            <div class="basic-form form1" id="cp-form">

            <h3 class="change_pass_title"><span><?=$lang[2]?>:</span> <?=$user_info[username]?> (<?=$user_info[realname]?>)</h3>

            <?php
            if ($new_pass_mess)  echo("<p class=\"confirm_mess\">$new_pass_mess</p>") ;
            ?>

                <form action="change_password.php" method="POST" id="changepass" name="changepass">
                    <input type="hidden" name="update_user" value="<?=$user_id?>"/>
                    <ul>
                        <li>
                            <label for="password1"><?=$lang[3];?>:</label>
                            <input id="password1" class="main-input" name="password1" type="password"  autocomplete="off"  autofocus pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{10,}" required title="<?=$lang[6]?>">
                            <span class="fa fa-eye eye show-text"></span>
                        </li>

                        <li id="second_li">
                            <label for="password"><?=$lang[4]?>:</label>
                            <input id="password"   class="main-input" name="password"  type="password"  autocomplete="off"  pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{10,}" required title="<?=$lang[6]?>">
                            <span class="fa fa-eye eye show-text"></span>
                        </li>

                        <li><button  class="btn btn-success" type="submit"><?=$lang[5]?></button></li>
                    </ul>
                </form>

            </div>





    </div>


    <div id="footer">
        <?php require_once"footer.php" ?>
    </div>


</div>


</body>
</html>
