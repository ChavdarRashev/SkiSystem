<?php
switch ($language) {
    case 'bg':
        $lang_head[0]="'Неделя', 'Понеделник', 'Вторник', 'Сряда', 'Четвъртък', 'Петък', 'Събота'";  
        break;
    case 'de':
        $lang_head[0]="'Sontag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag'";   
        break;
    default:
       $lang_head[0]="'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'";       
}
?>


<script>
function startTime() {
    var today = new Date();
    var h = today.getHours();
    var m = today.getMinutes();
    var s = today.getSeconds();
    
    var day = today.getDate();
    var month = today.getMonth();
    var year = today.getFullYear();
    var dayNm = today.getDay();
    
    m = checkTime(m);
    s = checkTime(s);
    
    day = checkTime(day);
    month = month+1;
    month = checkTime(month);
    dayNm = dayName (dayNm);
    
    document.getElementById('clock').innerHTML = h + ":" + m + ":" + s;
    document.getElementById('date').innerHTML = dayNm + " &nbsp;&nbsp;" + day + "." + month + "." + year;
    var t = setTimeout(startTime, 500);
}
function checkTime(i) {
    if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
    return i;
}
function dayName (i) {
	var days = [<?=$lang_head[0]?>];
  return days[i];
}


$(function() {
    startTime();
});

<?php
  // Next function is to add an CSS after the loading of the page
  // jquery ui insert via class option only with internal css declaration. External css declaration can not add with jquey
  // With this function includeCSSFile we can add external class declaration with jquery
?>

function includeCSSFile( file_url ) {
    var cssFile = document.createElement('link');
    cssFile.setAttribute('type', "text/css" );
    cssFile.setAttribute('rel', "stylesheet" );
    cssFile.setAttribute('href', file_url );
    document.getElementsByTagName("head").item(0).appendChild(cssFile);

}

// Javascrip обект и неговите данни се зареждат в полетата на форма. От JSON към web форм
 //На тази функция се подават javascript object и id на форма от страница.
// Функцията минава през взички input, select и textarea полета и взима техните имена.
//Ако в обекта има полета с име   еднакво с име на input поле във формата до данните от обекта се зареждат във формата
//Функцията да се допише за radio buttons
function update_record(array_data, name_of_form)
{


    //for input types - text, number, checkbox
    $("#"+name_of_form+" input").each(function() {
        var input = $(this);

        if (input.attr('name')=="MAX_FILE_SIZE" || input.attr('name')=="file[]") {return true; };
        //console.log(input.attr('name')+' - '+dataSet[array_id][input.attr('name')]);


        if (array_data[input.attr('name')]===undefined) {return true; };

        if ( $('input[name='+input.attr('name')+']').is(':checkbox'))
        {
            $('input[name='+input.attr('name')+']').val(1);
            if (array_data[input.attr('name')]==1)
            {
                $('input[name='+input.attr('name')+']').prop('checked', true);
            }
            else
            {
                $('input[name='+input.attr('name')+']').prop('checked', false);
            }
        }
        else
        {
            $('input[name='+input.attr('name')+']').val(array_data[input.attr('name')]);
        }

    });

    // for select type
    $("#"+name_of_form+" select").each(function() {
        var input = $(this);

        if (array_data[input.attr('name')]===undefined) {return true; };
        //console.log(input.attr('name')+' - '+array_data[input.attr('name')]);
        $('select[name='+input.attr('name')+']').val(array_data[input.attr('name')]);

    });

    // for textarea type
    $("#"+name_of_form+" textarea").each(function() {
        var input = $(this);

        if (array_data[input.attr('name')]===undefined) {return true; };
        //console.log(input.attr('name')+' - '+dataSet[array_id][input.attr('name')]);
        $('textarea[name='+input.attr('name')+']').val(array_data[input.attr('name')]);

    });

};

/* Bulgarian initialisation for the jQuery UI date picker plugin. */
/* Written by Stoyan Kyosev (http://svest.org). */
jQuery(function($){
    $.datepicker.regional['bg'] = {
        closeText: 'затвори',
        prevText: '&#x3C;назад',
        nextText: 'напред&#x3E;',
        nextBigText: '&#x3E;&#x3E;',
        currentText: 'днес',
        monthNames: ['Януари','Февруари','Март','Април','Май','Юни',
            'Юли','Август','Септември','Октомври','Ноември','Декември'],
        monthNamesShort: ['Яну','Фев','Мар','Апр','Май','Юни',
            'Юли','Авг','Сеп','Окт','Нов','Дек'],
        dayNames: ['Неделя','Понеделник','Вторник','Сряда','Четвъртък','Петък','Събота'],
        dayNamesShort: ['Нед','Пон','Вто','Сря','Чет','Пет','Съб'],
        dayNamesMin: ['Не','По','Вт','Ср','Че','Пе','Съ'],
        weekHeader: 'Wk',
        dateFormat: 'dd.mm.yy',
        firstDay: 1,
        isRTL: false,
        showMonthAfterYear: false,
        yearSuffix: ''};
    $.datepicker.setDefaults($.datepicker.regional['bg']);
});

</script>