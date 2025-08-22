<?php
//page lang settings
$language=$_SESSION['language'] ?? null;
switch ($language) {
    case 'bg':
        $lang_menu[1]="Основно табло";
        $lang_menu[2]="Екипировка под наем";
        $lang_menu[3]="Гардероб номенклатури";
        $lang_menu[4]="Гардероб цени";
        $lang_menu[5]="Гардероб - склад";
        $lang_menu[6]="Училище";
        $lang_menu[7]="Ски-учители";
        $lang_menu[8]="Календар";
        $lang_menu[9]="Цени";
        $lang_menu[10]="Клиенти";
        $lang_menu[11]="Справки";
        $lang_menu[12]="Администрация";
        $lang_menu[13]="Профил";
        $lang_menu[14]="Изход";
        $lang_menu[15]="Гардероб";
        break;
    case 'de':
        $lang_menu[1]="Dashboard";
        $lang_menu[2]="Ausrüstung verleih";
        $lang_menu[3]="Ausrüstung data domain";
        $lang_menu[4]="Ausrüstung Price";
        $lang_menu[5]="Skidepot - rack";
        $lang_menu[6]="Skischule";
        $lang_menu[7]="Skilehrer";
        $lang_menu[8]="Kalendar";
        $lang_menu[9]="Schule Preise";
        $lang_menu[10]="Kunden";
        $lang_menu[11]="Berichte";
        $lang_menu[12]="Benutzerverwaltung";
        $lang_menu[13]="Profil";
        $lang_menu[14]="Abmelden";
        $lang_menu[15]="Skidepot";
        break;
    default:
        $lang_menu[1]="Dashboard";
        $lang_menu[2]="Equipment rental ";
        $lang_menu[3]="Equipment data domain";
        $lang_menu[4]="Equipment price";
        $lang_menu[5]="Depotschränke";
        $lang_menu[6]="School";
        $lang_menu[7]="Ski instructors";
        $lang_menu[8]="Calendar";
        $lang_menu[9]="School prices";
        $lang_menu[10]="Customer";
        $lang_menu[11]="Reports";
        $lang_menu[12]="User manegement";
        $lang_menu[13]="Profile";
        $lang_menu[14]="Sign out";
        $lang_menu[15]="Depot";
}

//end of page lang settings
?>



<div id="header">

<div id="logo"><img src="images/logo.png"></div>
<div id="time">
	<div id="clock"></div>
	<div id="date"></div>
</div>	

</div>

<?php

if ($_SESSION['id'] ?? null) {

    $permission = $_SESSION['permission'];
    ?>

    <nav class="main-menu">

        <ul>

            <?php
            $k=1&$permission;
            if ($k!=0) {
            ?>
            <li><a href="dashboard.php"><?=$lang_menu[1]?></a></li>
            <?php } ?>


            <?php
            $k=2&$permission;
            if ($k!=0)
            {
                ?>
            <li class="dropdown">
                <a href="#" class="dropbtn"><?=$lang_menu[15]?> </a>
                <div class="dropdown-content">
                    <?php
                    $k=2&$permission;
                    if ($k!=0)
                    {
                        ?>
                        <a href="equipment_ski.php"><?=$lang_menu[2]?></a>
                    <?php } ?>

                <?php
                $k=4&$permission;
                if ($k!=0)
                {
                 ?>
                    <a href="#"><?=$lang_menu[3]?></a>
                <?php } ?>

                <?php
                $k=8&$permission;
                if ($k!=0)
                {
                 ?>
                    <a href="prices.php"><?=$lang_menu[4]?></a>
                <?php } ?>

                <?php
                $k=16&$permission;
                if ($k!=0)
                {
                    ?>
                    <a href="depot-rack.php"><?=$lang_menu[5]?></a>
                <?php } ?>


                </div>
            </li>
            <?php } ?>


            <?php
            $k=32&$permission;
            if ($k!=0)
            {
                ?>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropbtn"><?=$lang_menu[6]?> </a>
                    <div class="dropdown-content">
                        <?php
                        $k=64&$permission;
                        if ($k!=0)
                        {
                            ?>
                            <a href="#"><?=$lang_menu[7]?></a>
                        <?php } ?>

                        <?php
                        $k=128&$permission;
                        if ($k!=0)
                        {
                            ?>
                            <a href="#"><?=$lang_menu[8]?></a>
                        <?php } ?>

                        <?php
                        $k=256&$permission;
                        if ($k!=0)
                        {
                            ?>
                            <a href="#"><?=$lang_menu[9]?></a>
                        <?php } ?>


                    </div>
                </li>
            <?php } ?>



            <?php
            $k=512&$permission;
            if ($k!=0) {
                ?>
                <li><a href="#home"><?=$lang_menu[10]?></a></li>
            <?php } ?>

            <?php
            $k=1024&$permission;
            if ($k!=0) {
                ?>
                <li><a href="#home"><?=$lang_menu[11]?></a></li>
            <?php } ?>

            <?php
            $k=2048&$permission;
            if ($k!=0) {
                ?>
                <li><a href="admin.php"><?=$lang_menu[12]?></a></li>
            <?php } ?>



            <li style="float:right"><a id="exit_icon" class="active" href="logout.php"><?=$lang_menu[14]?></a></li>

            <?php
            $k=4096&$permission;
            if ($k!=0) {
                ?>
                <li style="float:right"><a id="profile_icon" class="active" href="change_password.php"><?=$lang_menu[13]?></a></li>
            <?php } ?>


        </ul>

    </nav>
    <?php
    }
    ?>