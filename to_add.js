$(document).ready(() => {

function create_empty_package({title = 'Пакет', at = '', class_list = '', item = false, data_value = 0} = {}) {

    const container = document.createElement('div');
    const argu = arguments[0];
    for (const key in argu) {
        container.dataset[key] = argu[key];
    }
    if (!item) {
        container.classList = `package_container ${class_list}`;
        if (data_value) container.dataset.value = data_value;
    }
    else {
        container.classList = `item_container ${class_list}`;
    }
    const head = document.createElement('div');
    head.classList = 'package_head';
    const body = document.createElement('div');
    body.classList = 'package_body';
    if (!item) {
        const title_element = document.createElement('h4');
        title_element.classList = 'title';
        title_element.innerHTML = title;
        head.appendChild(title_element);
        const button_remove = document.createElement('button');
        button_remove.type = 'button';
        button_remove.classList = 'button--remove_container';
        button_remove.innerHTML = 'премахни';
        head.appendChild(button_remove);
        container.appendChild(head);
    }
    container.appendChild(body);
    if (at) {
        const wrapper = document.querySelector(at);
        wrapper.appendChild(container);
        return false;
    }
    return container;

}

function create_item({number = 0,
                         brand_autocomplete = 'Filler',
                         image_src = ' ',
                         type_name = 'Filler',
                         gender_name = '',
                         lengths = '',
                         price_value = ''
                     } = {}) {

    const container = document.createElement('div');
    container.classList = 'item clearfix';
    container.dataset.number = number;
    const pull_image = document.createElement('div');
    pull_image.classList = 'pull-left';
    const img = document.createElement('img');
    img.classList = 'image';
    img.src = image_src;
    const pull_information = document.createElement('div');
    pull_information.classList = 'pull-left information';
    const p_names = document.createElement('p');
    p_names.innerHTML = `${brand_autocomplete}  ${type_name}`;
    const p_number = document.createElement('p');
    p_number.innerHTML = `Номер ${number}`;
    const p_description = document.createElement('p');
    p_description.innerHTML = `${gender_name} ${lengths ? lengths + ' см' : ''}`;
    const pull_button = document.createElement('div');
    pull_button.classList = 'pull-right';
    const button_close = document.createElement('button');
    button_close.classList = 'button--remove_item';
    button_close.type = 'button';
    const i_close = document.createElement('i');
    i_close.classList = 'fas fa-times';
    pull_image.appendChild(img);
    pull_information.appendChild(p_names)
    pull_information.appendChild(p_number)
    pull_information.appendChild(p_description);
    const argu = arguments[0];
    for (const key in argu) {
        container.dataset[key] = argu[key];
    }
    if (price_value) {
        const p_price = document.createElement('p');
        p_price.innerHTML = `${price_value} лв`;
        pull_information.appendChild(p_price);
        container.dataset.value = price_value;
    }
    button_close.appendChild(i_close);
    pull_button.appendChild(button_close);
    container.appendChild(pull_image);
    container.appendChild(pull_information);
    container.appendChild(pull_button);
    return container;

}


/* Add package */
$(document).on('click.add_package', '.right-dashboard-layout .packet_name_row .button--package-select', e => {

    const {price_value, price_name} = e.target.attributes;
const title = `Пакет ${price_name.value} ${price_value.value} лева`;
create_empty_package({title, at : '.package_list_wrapper', data_value : price_value.value});
add_to_total(price_value.value);

});
/* END Add package*/


/* Add item to package */
$(document).on('click.add_item_to_package', 'table.dataTable tbody td.packet-control', function(e) {

    const tr = $(e.target).parents('tr');
    if (tr.hasClass('tr_disabled')) {
        console.log('Item is disabled');
        return false;
    }
    const $chosen_package = $('.package_container--chosen');
    if (!$chosen_package.length) {
        console.log('NO PACKAGE CHOSEN');
        return false;
    }
    const $table = $(this).parents('.dataTable');
    const data_table = $table.DataTable();
    const temp_id = data_table.row(this).id();
    const chosen_dataset = data_table.data()[temp_id];
    const {number, brand_autocomplete, image_html, type_name, gender_name, lengths} = chosen_dataset;
    const regex_img = /<img.*?src=[",'](.*?)[",']/g;
    const image_src = regex_img.exec(image_html)[1];
    tr.attr('data-target', number);
    tr.addClass('tr_disabled');
    const item = create_item({number, brand_autocomplete, image_src, type_name, gender_name, lengths});
    $chosen_package.find('.package_body').append(item);

});
/* END  Add item to package */

/* Remove item from package */
$(document).on('click.remove_item_package', '.item .button--remove_item', e => {

    const $button = $(e.target);
const $item = $button.parents('.item');
const item_number = $item.data().number;
let tr = $(`.dataTable tbody tr[data-target="${item_number}"]`);
if (!tr.length) {
    const td = $(`.dataTable tbody tr td:contains(${item_number})`);
    tr = td.parents('tr.tr_disabled');
}
tr.removeClass('tr_disabled');
$item.remove();
const item_body_childs = $('.item_list_wrapper .package_body >');
if (!item_body_childs.length) {
    $('.item_list_wrapper .item_container').remove();
}
const value = $item.data().value;
add_to_total(- +value);

});
/* END Remove item from package */

/* Remove package */

$(document).on('click.remove_package', '.package_container .button--remove_container', e => {

    let $package = $(e.target).parents('.package_container');
const $items = $package.find('.item');
$items.each((index, item) => {
    const item_number = item.dataset.number;
let tr = $(`.dataTable tbody tr[data-target="${item_number}"]`);
if (!tr.length) {
    const td = $(`.dataTable tbody tr td:contains(${item_number})`);
    tr = td.parents('tr.tr_disabled');
}
tr.removeClass('tr_disabled');
});
const value = $package.data().value;
add_to_total(- +value);
$package.remove();

});

/* END Remove package */

/* Add item to no package */
$(document).on('click.add_item_no_package', 'table.dataTable tbody td.order-control', function(e) {

    const tr = $(e.target).parents('tr');
    if (tr.hasClass('tr_disabled')) {
        console.log('This item is disabled');
        return false;
    }
    let $item_holder = $('.item_container');
    if (!$item_holder.length) {
        const container = create_empty_package({at : '.item_list_wrapper', class_list : '', item : true});
        $item_holder = $('.item_list_wrapper .item_container');
    }
    const $table = $(this).parents('.dataTable');
    const data_table = $table.DataTable();
    const temp_id = data_table.row(this).id();
    const chosen_dataset = data_table.data()[temp_id];
    const {number, brand_autocomplete, image_html, type_name, gender_name, lengths, price_value} = chosen_dataset;
    const regex_img = /<img.*?src=[",'](.*?)[",']/g;
    const image_src = regex_img.exec(image_html)[1];
    tr.attr('data-target', number);
    tr.addClass('tr_disabled');
    const item = create_item({number, brand_autocomplete, image_src, type_name, gender_name, lengths, price_value});
    $item_holder.find('.package_body').append(item);
    add_to_total(price_value);

});
/* END Add item to no package */

/* Change chosen package */
$(document).on('click.switch_chosen_package', '.package_list_wrapper .package_container:not(.package_container--chosen)', e => {

    if (e.currentTarget.classList.contains('package_container--item')) return;
const chosen_old = document.querySelector('.package_container--chosen');
chosen_old && chosen_old.classList.remove('package_container--chosen');
const chosen_now = e.currentTarget;
chosen_now.classList.add('package_container--chosen');

});
/* END Change chosen package */

// window.to_total_days = 2;

/* Add/substract from total */
function add_to_total(to_add = 0, days_prop) {

    const days =  !!days_prop ? days_prop : (window.to_total_days || 1);
    if (!+to_add) to_add = 0;
    const total_span = document.querySelector('.total_order_value');
    let sum_now = +total_span.dataset.value;
    if (sum_now < 0) {
        console.warn('Total sum is less than 0, something went wrong');
        return false;
    }
    const sum_after = sum_now + +to_add;
    total_span.dataset.value = sum_after.toFixed(2);
    const sum_after_days = sum_after * days;
    total_span.innerHTML = sum_after_days.toFixed(2);
    $("#real_price").val(sum_after_days.toFixed(2));
    $("#regular_price").val(sum_after_days.toFixed(2));

}
/* making it global */
window.add_to_total = add_to_total;
/* END Add/substract from total */

/* Form submit */
$(document).on('submit.order_submit', '#formOrder', e => {

    e.preventDefault();
const packages = Array.from(document.querySelectorAll('.package_list_wrapper .package_container'));
const packages_array = [];
packages.forEach(package => {
    const object = {
        dataset : Object.assign({}, package.dataset),
        items : []
    };
const items_in_package = Array.from(package.querySelectorAll('.item'));
items_in_package.forEach(item => {
    const item_object = {
        dataset : Object.assign({}, item.dataset)
    };
object.items.push(item_object);
});
packages_array.push(object);
});
const items = Array.from(document.querySelectorAll('.item_list_wrapper .item_container .item'));
const items_array = [];
items.forEach(item => {
    const object = {
        dataset : Object.assign({}, item.dataset)
    };
items_array.push(object);
});
const to_send = {
    packages_array,
    items_array,
};
const form = new FormData(e.target);
form.append('arrays', JSON.stringify(to_send));
sessionStorage.setItem('form', JSON.stringify($(e.target).serializeArray()));
// sessionStorage.setItem('saved', JSON.stringify(to_send));

$.ajax({
  method : 'POST',
  url : 'dashboard_new_order_save.php',
  enctype : 'multipart/form-data',
  processData : false,
  contentType : false,
  cache : false,
  data : form
})
    .done(function( msg ) {

        var url = 'dashboard.php';
        var form = $('<form action="' + url + '" method="post">' +
            '<input type="text" name="searchcode" value="' + msg + '" />' +
            '<input type="hidden" name="new_order" value="1" />' +
            '</form>');
        $('body').append(form);
        form.submit();
    })
.fail(error => {
  console.log(error);
  /*
  Request Failed
  Failure logic here
  */
});
return false;

});
/* END  Form submit */

/* Recreate from JSON*/


/* To delete */
/*const json_string = '{"packages_array":[{"dataset":{"title":"Пакет A7 23.00 лева","at":".package_list_wrapper","data_value":"23.00","value":"23.00"},"items":[{"dataset":{"number":"10100131","brand_autocomplete":"Atomic","image_src":"http://tolerantit.com/ski/pic.php?id=93&l=62980","type_name":"Alpine - All mountain ","gender_name":"unisex","lengths":"164"}},{"dataset":{"number":"10100132","brand_autocomplete":"Atomic","image_src":"http://tolerantit.com/ski/pic.php?id=94&l=107757","type_name":"Alpine - Piste","gender_name":"men","lengths":"190"}},{"dataset":{"number":"10100319","brand_autocomplete":"Dalbello","image_src":"http://tolerantit.com/ski/pic.php?id=90&l=304608","type_name":"Alpine ski boots","gender_name":"unisex","lengths":"undefined"}}]},{"dataset":{"title":"Пакет A2 4.56 лева","at":".package_list_wrapper","data_value":"4.56","value":"4.56"},"items":[{"dataset":{"number":"10100127","brand_autocomplete":"Atomic","image_src":"http://tolerantit.com/ski/pic.php?id=59&l=62980","type_name":"Alpine - All mountain ","gender_name":"unisex","lengths":"180"}}]}],"items_array":[{"dataset":{"number":"10100130","brand_autocomplete":"Fischer","image_src":"http://tolerantit.com/ski/pic.php?id=91&l=112560","type_name":"Alpine - All mountain ","gender_name":"unisex","lengths":"168","price_value":"19.50","value":"19.50"}},{"dataset":{"number":"10100128","brand_autocomplete":"Atomic","image_src":"http://tolerantit.com/ski/pic.php?id=70&l=31973","type_name":"Alpine - All mountain ","gender_name":"unisex","lengths":"190","price_value":""}}]}';
let json = JSON.parse(json_string);
const json_form_string = '{"note" : "some notes", "client_first_name":"aaaa","client_last_name":"bbbbbbbbb","client_organization_name":"cccccc","client_id":"dddddddd","client_document":"wwwwwwwwww","client_description":"          wwqqqqqqq          ","MAX_FILE_SIZE":"10485760"}'
const json_form = JSON.parse(json_form_string);
json.form = json_form;
console.log(json);
generate_from_json(json);*/
/* END To delete */

/*
  EXAMPLE JSON
  {
    days : 1,
    form : {
      client_description : "Some description",
      client_document : "documentt",
      client_first_name : "Ivan",
      client_id : "3239494949",
      client_last_name : "Ivanov",
      client_organization_name : "Organization",
      MAX_FILE_SIZE : "10485760"
    },
    packages_array : [
      {
        dataset : {
          value : '23.00'
        },
        items : [
          {
            dataset : {}
          }
        ]
      }
    ],
    items_array : [
      {
        dataset : {}
      }
    ]
  }
*/
function generate_from_json(json) {

    const days = json.days || window.to_total_days || 1;
    json.packages_array && json.packages_array.forEach(package => {
        create_empty_package(package.dataset);
    const $package = $('.package_container').eq(-1);
    add_to_total(+package.dataset.value, +days);
    package.items.forEach(item => {
        const item_dom = create_item(item.dataset);
    $package.find('.package_body').append(item_dom);
    disable_tr_of_json({number : item.dataset.number});
});
});
    let $item_holder = $('.item_container');
    if (!!json.items_array && !!json.items_array.length && !$item_holder.length) {
        const container = create_empty_package({at : '.item_list_wrapper', class_list : '', item : true});
        $item_holder = $('.item_list_wrapper .item_container');
    }
    json.items_array && json.items_array.forEach(item => {
        const item_dom = create_item(item.dataset);
    $item_holder.find('.package_body').append(item_dom);
    add_to_total((+item.dataset.price_value || +item.dataset.price || 0), +days);
    disable_tr_of_json({number : item.dataset.number});
});
    if (!!json.form) {
        const $form = $('#formOrder');
        for (const key in json.form) {
            const value = json.form[key];
            const $input = $form.find(`input[name="${key}"], textarea[name="${key}"]`);
            $input.val(value);
        }
    }
}
/* making it global */
window.generate_from_json = generate_from_json;
/* END Recreate from JSON*/

/* Disable tr based of json */
function disable_tr_of_json({number = 0} = {}) {

    const $td = $(`.dataTable tbody tr td:contains(${number})`);
    const $tr = $td.parents('tr');
    $tr.addClass('tr_disabled');

};
/* END Disable tr based of json */

});
