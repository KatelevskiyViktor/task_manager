function remember_me() {

    let email = $('#email');
    let pass = $('#password');
    let nik = $('#nik');

    email.val($.cookie('email'));
    pass.val($.cookie('password'));
    nik.val($.cookie('nik'));

    $( '#remember' ).on("change", function() {
        if(this.checked === true)
        {
            $.cookie('email', email.val(), {expires: 7});
            $.cookie('password', pass.val(), {expires: 7});
            $.cookie('nik', nik.val(), {expires: 7});
        }else if (this.checked === false) {
            $.removeCookie('email');
            $.removeCookie('password');
            $.removeCookie('nik');
        }

    });

}

function view_pass(sel1, sel2) {
    $(sel1).on('click', function(){
        if ($(sel2).attr('type') === 'password'){
            $(sel1).addClass('view');
            $(sel2).attr('type', 'text');
        } else {
            $(sel1).removeClass('view');
            $(sel2).attr('type', 'password');
        }
        return false;
    });
}

function splt(str){
    let workers = str.split(',');
    let workers_with_ids = [];
    $.each(workers, function (index, worker){
        workers_with_ids.push(worker.split(';'));
    })
    return workers_with_ids;
}

function get_data_on_date(){
    $('.applyBtn').on('click', function (){
        let dates = $('.drp-selected').text().split('-');
        filter(dates);
    })
}

function more(btn, start, data, url, task=true, adrs=false, worker=false, usr_task=false){
    let start_from = start;
    $(btn).off('click');
    $(btn).on('click', function (){
        data.start_from = start_from;
        $.ajax({
            type: 'POST',
            data: data,
            url: url,
            success: function(data){
                let items = jQuery.parseJSON(data)
                if (data.length > 0 && task) {
                    each_to_task(items);
                    start_from += start;
                } else if(adrs && data.length > 0){
                    each_to_adr(items);
                    start_from += start;
                } else if(worker && data.length > 0){
                    each_to_wrks(items);
                    start_from += start;
                }else if(usr_task && data.length > 0){
                    each_to_usr_tasks(items);
                    start_from += start;
                }
            }
        });
    })
}

function each_to_adr(adrs){
    $.each(adrs, function(index, adr){
        $('.adrs_tbody').append('<tr class="adr' + adr.id + '" data-title="' + adr.title + '"><td>' + adr.id + '</td>' +
        '<td class="view_adr_title"><a>' + adr.title + '</a></td><td><a data-id="' + adr.id +
            '" class="btn btn-info btn-sm edit_btn" href="#edit_adr" rel="modal:open"><i class="fas fa-pencil-alt">' +
            '</i> Изм.</a> <a data-id="' + adr.id + '" class="btn btn-danger btn-sm del_btn" href="#del_adr" rel="modal:open">' +
            '<i class="fas fa-trash"></i> Удал.</a></td></tr>');
    });
    edit_adr();
    del_adr();
}

function each_to_wrks(wrks){
    $.each(wrks, function(index, wrk){
        $('.wrks_tbody').append('<tr class="worker' + wrk.id + '" data-fio="' + wrk.fio + '" data-position="' + wrk.post +
        '" data-login="' + wrk.nik + '"><td>' + wrk.id + '</td><td class="view_worker_fio"><a>' + wrk.fio +
        '</a></td><td class="view_worker_post">' + wrk.post + '</td><td><a data-id="' + wrk.id +
            '" class="btn btn-info btn-sm edit_btn" href="#edit_task" rel="modal:open"><i class="fas fa-pencil-alt">' +
            '</i> Изм.</a> <a data-id="' + wrk.id + '" class="btn btn-danger btn-sm del_btn" href="#del_task" rel="modal:open">' +
            '<i class="fas fa-trash"></i> Удал.</a></td></tr>');
    });
    edit_worker();
    del_worker();
}


function search() {
    $('.srch-btn').on('click', function (e) {
        e.preventDefault()
        let srch_data = $('.srch_inpt').val();
        $.ajax({
            type: 'POST',
            data: {'srch_data': srch_data},
            url: '/adm/main/search',
            success: function (data) {
                more_for_all(data, 'btn-more', 'btn-more-srch', 5, '/adm/main/more_for_srch', {
                    'start_from': 5,
                    'srch_data': srch_data
                })
            }
        });
    })
}


function each_to_task(tasks) {
    $.each(tasks, function (index, task) {

        let wrks_adrs = option_to_str(task.workers, task.adrs);
        let overdue = '';

        let status_str;
        if (task.status === '1') status_str = '<span class="badge badge-success">Выполнено</span>'
        else status_str = '<span class="badge badge-secondary">В процессе</span>'

        if(date_now(true) > task.date_execution && task.status === '0') overdue = ' overdue_task';
        $('.task_tbody').append(
            '<tr class="task' + task.id + overdue + '" data-title="' + task.title + '" data-description="' + task.description + '"' +
            ' data-workers="' + task.workers + '" data-adrs="' + task.adrs + '" data-status="' + task.status + '" data-imgs="' + task.imgs + '" data-usr-imgs="' + task.usr_imgs + '" data-date-exec="' + task.date_execution.slice(0, -3) + '"><td>' +
            task.id + '</td><td class="title_td">' + task.title + '</td><td class="date_execution">' + task.date_execution + '</td><td>' +
            '<select class="custom-select form-control-border border-width-2 workers_select" id="exampleSelectBorderWidth2">'
            + wrks_adrs[0] + '</select></td><td><select class="custom-select form-control-border border-width-2 adrs_select" id="exampleSelectBorderWidth2">' +
            wrks_adrs[1] + '</select></td><td class="project-state">' + status_str + '</td>' +
            '<td class="project-actions text-right"><a data-id="' + task.id + '" class="btn btn-primary btn-sm view_btn" href="#view_task" rel="modal:open">' +
            '<i class="fas fa-folder"></i> Показ.</a> <a data-id="' + task.id + '" class="btn btn-info btn-sm edit_btn" href="#edit_task" rel="modal:open">' +
            '<i class="fas fa-pencil-alt"></i> Изм.</a> <a data-id="' + task.id + '" class="btn btn-danger btn-sm del_btn" href="#del_task" rel="modal:open">' +
            '<i class="fas fa-trash"></i> Удал.</a></td></tr>'
        );
    });
    view_task();
    edit_task();
    del_task();
}


function found_by(some_selector){
    $(some_selector).on('change', function (){
        let dates = $('.drp-selected').text().split('-');
        if (dates[0] === '') dates = $('.date-input').val().split('-');
        filter(dates);

    });
}

function check_selects(some_selector, with_ids= false){
    let str = "";
    let select = $( some_selector + " option:selected" );
    let sep = ',';

    select.each(function(index) {
        let item = $( this );
        let id = '';
        if(with_ids) id = item.attr('data-id') + ';';
        if(select.length === 1 || (index + 1) === select.length) sep = '';
        str += (id + item.text() + sep);

    });
    return str;
}

function filter(dates){
    dates[0] = $.trim(dates[0].replaceAll('/', '-'));
    dates[1] = $.trim(dates[1].replaceAll('/', '-'));
    let str_wrks = check_selects('.select-wrks');
    let str_adrs = check_selects('.select-adrs');
    $('.task_tbody').empty();
    $.ajax({
        type: 'POST',
        data: {'dates' : dates,
            'str_adrs' : str_adrs,
            'str_wrks' : str_wrks},
        url: '/adm/main/find_by_date',
        success: function(data){
            more_for_all(data, 'btn-more-srch', 'btn-more', 10, '/adm/main/more', {'start_from' : 10})
        }
    });

}

function add_task(){
        $('.btn_add_task').on('click', function (){
            let str_wrks = check_selects('.select-wrks', true);
            let str_adrs = check_selects('.select-adrs', true);
            let title = $('.title_task').val();
            let desctn = $('.desctn_task').val();
            let date = $('.datetimepicker-input').val();
            if (window.FormData === undefined){
                alert('В вашем браузере FormData не поддерживается. Файлы не получиться передать.')
            } else {
                let fd = new FormData();
                $.each($("#input_file_adm")[0].files,function(key, input){
                    fd.append('file[]', input);
                });
                fd.append('title', title);
                fd.append('wrks', str_wrks);
                fd.append('adrs', str_adrs);
                fd.append('desctn', desctn);
                fd.append('date', date);

                $.ajax({
                    type: "POST",
                    url: '/adm/task/save',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: fd,
                    success: function(data){
                        each_to_notification(data);
                    }
                });
            }
        })
}

function close(){
    $('.cross_close').on('click', function (){
        $('.alert').remove();
    })
}


function view_task(){
    let view_btn = $('.view_btn');
    view_btn.off('click');
    view_btn.on('click', function (){
        let id = $(this).attr('data-id');
        let task = $('.task' + id);
        let adrs = '';
        let wrkrs = '';
        let imgs = '';
        let uimgs = '';
        let tadi = task.attr('data-imgs');
        let tadui = task.attr('data-usr-imgs');

        $.each(splt(task.attr('data-adrs')), function(index, adr) {
            adrs += adr[1] + '; '
        });
        $.each(splt(task.attr('data-workers')), function(index, wrkr) {
            wrkrs += wrkr[1] + '; '
        });

        if(tadi !== ''){
            let ai = splt(tadi);
            $.each(ai, function(index, img) {
                imgs += '<img class="img_task small_size" src="/img/' + img + '" alt="">'
            })
            $('.modal-imgs').html(imgs);

        }else $('.modal-imgs').html('');

        if(tadui !== '' && tadui !== null){
            let ui = splt(tadui)

            $.each(ui, function(index, img) {
                uimgs += '<img class="img_task small_size" src="/img/usr/' + img + '" alt="">'
            })
            $('.modal-usr-imgs').html(uimgs);
        }else $('.modal-usr-imgs').html('');

        full_img();
        $('.modal-title').text(task.attr('data-title'));
        $('.modal-description').text(task.attr('data-description'));
        $('.modal-date-exec').text(task.attr('data-date-exec'));
        $('.modal-adrs').text(adrs);
        $('.modal-wrkrs').text(wrkrs);

    })
}
function full_img(){
        $('.img_task').on('click', function (){
            let item = $(this);
            if (item.hasClass('small_size'))item.addClass('full_size').removeClass('small_size');
            else if (item.hasClass('full_size'))item.addClass('small_size').removeClass('full_size');
        })

}

function edit_task(){
    let edit_btn = $('.edit_btn');
    edit_btn.off('click');
    edit_btn.on('click', function (){
        $('.input_file').val('');
        let id = $(this).attr('data-id');
        let task = $('.task' + id);
        let imgs = '';
        let tadi = task.attr('data-imgs');
        let status_div = $('.status_span');
        let sch = $('.success_checker');
        let success_span = '<span class="badge badge-success"> Выполнено </span>';
        let secondary_span = '<span class="badge badge-secondary"> В процессе </span>';
        $('.title_task').val(task.attr('data-title'));
        $('.desctn_task').val(task.attr('data-description'));
        $('.datetimepicker-input').val(task.attr('data-date-exec'));
        each_for_edit_select('data-adrs', '.select-adrs-edit', '.edit_adrs', task);
        each_for_edit_select('data-workers', '.select-wrks-edit', '.edit_wrkrs', task);


        if(tadi !== ''){
            let imgs_arr = splt(tadi);
            $.each(imgs_arr, function(index, img) {
                imgs += '<div class="img_edit_div"><img class="img_task small_size" src="/img/' + img + '" alt="">' +
                    '<div class="div_cross" data-img-name="' + img + '"><i class="fas fa-times-circle"></i></div></div>'
            })
            $('.edit-imgs').html(imgs);
            full_img();
            del_img(imgs_arr, task, id, '/adm/task/upd_imgs_task', 'data-imgs');

        } else $('.edit-imgs').html('');
        add_edited_data(id);

        if(parseInt(task.attr('data-status'))){

            sch.prop('checked', true);
            status_div.html(success_span);
        }
        else {
            sch.prop('checked', false);
            status_div.html(secondary_span);
        }
        status_changer(id, status_div, task, success_span, secondary_span, sch, '/adm/task/status_changer');
    })
}

function each_for_edit_select(data_str, selector, op_sel, task){
    $(selector).val(null).trigger('change');
    let items = [];

    $.each(splt(task.attr(data_str)), function(index, item) {
        $(op_sel).each(function(index, element){
            if(item[1] === element.text)items.push(element.text);
        })
    })
    $(selector).val(items).trigger('change');

    $('.select2').select2();
}

function del_img(imgs_arr, task, id, path, data_tag) {

    $('.div_cross').on('click', function () {
        let item = $(this);
        item.parent('.img_edit_div').remove();
        let img_del = item.attr('data-img-name');
        let imgs = '';
        let num = imgs_arr.length
        if (num !== 1) {
            $.each(imgs_arr, function(index, im) {
                if (img_del !== im[0]) imgs += im + ',';
            })
            imgs = imgs.slice(0, -1);
        }

        task.attr(data_tag, imgs);
        imgs_arr = splt(imgs);

        $.ajax({
            type: "POST",
            url: path,
            data: {'img_del' : img_del,
                    'imgs_add' : imgs,
                    'id' : id},
            success: function (data) {

                each_to_notification(data);
            }
        });

    });
}


function add_edited_data(id){
    let btn = $('.add_edit_btn');
    let task = $('.task' + id);
    let all_imgs = '';
    btn.off('click');
    btn.on('click', function (){
        let str_wrks = check_selects('.select-wrks-edit', true);
        let str_adrs = check_selects('.select-adrs-edit', true);
        let title = $('.title_task').val();
        let desctn = $('.desctn_task').val();
        let date_exec = $('.date_exec_edit').val();
        let new_imgs = ''
        let wrks_adrs = [];
        let imgs = task.attr('data-imgs');
        let files = $("#input_file_adm")[0].files;
        if (window.FormData === undefined){
            alert('В вашем браузере FormData не поддерживается. Файлы не получиться передать.')
        } else {
            let fd = new FormData();
            $.each(files, function(key, input){
                fd.append('file[]', input);
                new_imgs += date_now() + '/' + input.name
                if(files.length > 1 && files.length-1 !== key) new_imgs += ',';
            });
            if(imgs !== '' && new_imgs !== '')new_imgs = ',' + new_imgs;
            all_imgs = imgs + new_imgs;

            fd.append('id', id);
            fd.append('title', title);
            fd.append('wrks', str_wrks);
            fd.append('adrs', str_adrs);
            fd.append('desctn', desctn);
            fd.append('date_exec', date_exec);
            fd.append('imgs', imgs);


            $.ajax({
                type: "POST",
                url: '/adm/task/upd_task',
                cache: false,
                contentType: false,
                processData: false,
                data: fd,
                success: function(data){
                    each_to_notification(data);
                    task.attr('data-title', title);
                    task.children('.title_td').html(title);
                    task.attr('data-date-exec', date_exec);
                    task.find('.date_execution').html(date_exec);
                    task.attr('data-adrs', str_adrs);
                    task.attr('data-workers', str_wrks);
                    wrks_adrs = option_to_str(str_wrks, str_adrs);
                    task.find('.workers_select').html(wrks_adrs[0]);
                    task.find('.adrs_select').html(wrks_adrs[1]);
                    task.attr('data-description', desctn);
                    task.attr('data-imgs', all_imgs);
                    if(all_imgs !== ''){
                        let ai = splt(all_imgs);
                        let html_imgs = '';
                        $.each(ai, function(index, img) {
                            html_imgs += '<div class="img_edit_div"><img class="img_task small_size" src="/img/' + img + '" alt="">' +
                                '<div class="div_cross" data-img-name="' + img + '"><i class="fas fa-times-circle"></i></div></div>'
                        })
                        $('.edit-imgs').html(html_imgs);
                        full_img();
                        del_img(ai, task, id, '/adm/task/upd_imgs_task', 'data-imgs');
                    }
                }
            });
        }
    })

}

function option_to_str(workers, adrs){
    let workers_str = '';
    $.each(splt(workers), function(index, worker) {
        workers_str += '<option data-id="' + worker[0]  + '">' + worker[1] + '</option>'
    });

    let adrs_str = '';
    $.each(splt(adrs), function(index, adr) {
        adrs_str += '<option data-id="' + adr[0]  + '">' + adr[1] + '</option>'
    });

    return [workers_str, adrs_str];
}

function del_task(){
    let del_btn = $('.del_btn');
    del_btn.off('click');
    del_btn.on('click', function (){
        let id = $(this).attr('data-id');
        let task =  $('.task' + id);
        let title = task.attr('data-title');
        let imgs = task.attr('data-imgs');
        let usr_imgs = task.attr('data-usr-imgs');
        let yes_btn = $('.yes_del_btn');
        $('.title_del_div').html('Удалить задачу "' + title + '"?');
        yes_btn.off('click');
        yes_btn.on('click', function (){
            $.ajax({
                type: "POST",
                url: '/adm/task/del_task',
                data: {'id' : id,
                    'imgs': imgs,
                'usr_imgs': usr_imgs},
                success: function(data){
                    each_to_notification(data);
                    task.remove();
                    $.modal.close();

                }
            })
        })
    })
}

function more_for_all(data, btn, btn_more, num_limit, url, more_data){
    let tasks = jQuery.parseJSON(data)
    if (data.length > 0) {
        $('.task_tbody').empty();
        let div_btn_more = $('.div-btn-more');
        if($('.div-btn-more>button').hasClass(btn)) {
            div_btn_more.empty();
            div_btn_more.append('<button type="button" class="btn btn-primary ' + btn_more + '">Показать ещё</button>')
        }
        more('.' + btn_more, num_limit, more_data, url);
        each_to_task(tasks);
    }
}

function add_worker(){
    let btn = $('.btn_add_worker');
    btn.off('click');
    btn.on('click', function (){
        let fio = $('.fio_worker').val();
        let login = $('.login_worker').val();
        let position = $('.position_worker').val();
        let pass = $('.password_worker').val();

        $.ajax({
            type: "POST",
            url: '/adm/worker/save',
            data: {
                'password': pass,
                'position': position,
                'login': login,
                'fio': fio,
            },
            success: function (data) {
                each_to_notification(data);
            }
        });
    })
}

function edit_worker(){
    let edit_btn = $('.edit_btn');
    edit_btn.off('click');
    edit_btn.on('click', function (){
        let id = $(this).attr('data-id');
        let worker = $('.worker' + id);
        $('.position_worker').val(worker.attr('data-position'));
        $('.fio_worker').val(worker.attr('data-fio'));
        $('.login_worker').val(worker.attr('data-login'));
        $('.password_worker').val('');
        add_edit_worker(id);
    })
}

function add_edit_worker(id){
    let btn = $('.btn_add_worker');
    btn.off('click');
    btn.on('click', function (){
        let fio = $('.fio_worker').val();
        let login = $('.login_worker').val();
        let position = $('.position_worker').val();
        let pass = $('.password_worker').val();

        $.ajax({
            type: "POST",
            url: '/adm/worker/save_edited',
            data: {
                'password': pass,
                'position': position,
                'login': login,
                'fio': fio,
                'id': id
            },
            success: function (data) {
                each_to_notification(data);
                let worker = $('.worker' + id);
                worker.attr('data-fio', fio);
                worker.find('.view_worker_fio').html(fio);
                worker.attr('data-position', position);
                worker.find('.view_worker_post').html(position);
                worker.attr('data-login', login);
                $.modal.close();
            }
        });
    })
}

function del_worker(){
    let del_btn = $('.del_btn');
    del_btn.off('click');
    del_btn.on('click', function (){
        let id = $(this).attr('data-id');
        let worker =  $('.worker' + id);
        let fio = worker.attr('data-fio');
        let yes_btn = $('.yes_del_btn');
        $('.title_del_div').html('Удалить задачу "' + fio + '"?');

        yes_btn.off('click');
        yes_btn.on('click', function (){
            $.ajax({
                type: "POST",
                url: '/adm/worker/delete',
                data: {'id' : id,},
                success: function(data){
                    each_to_notification(data);
                    worker.remove();
                    $.modal.close();
                }
            })
        })
    })
}

function add_address(){
    $('.btn_add_address').on('click', function (){
        let address = $('.added_address').val();
        $.ajax({
            type: "POST",
            url: '/adm/address/save',
            data: {
                'address': address,
            },
            success: function (data) {
               each_to_notification(data);
            }
        });
    })
}

function edit_adr(){
    let edit_btn = $('.edit_btn');
    edit_btn.off('click');
    edit_btn.on('click', function (){
        let id = $(this).attr('data-id');
        let adr = $('.adr' + id);
        let btn = $('.btn_edit_adr');
        $('.title_adr').val(adr.attr('data-title'));
        btn.off('click');
        btn.on('click', function (){
            let address = $('.title_adr').val();
            $.ajax({
                type: "POST",
                url: '/adm/address/upd',
                data: {
                    'id': id,
                    'address': address
                },
                success: function (data) {
                    each_to_notification(data);
                    if(address){
                        adr.attr('data-title', address);
                        adr.find('.view_adr_title').html(address);
                    }

                    $.modal.close();
                }
            });
        })
    })
}

function del_adr(){
        let del_btn = $('.del_btn');
        del_btn.off('click');
        del_btn.on('click', function (){
        let id = $(this).attr('data-id');
        let adr =  $('.adr' + id);
        let title = adr.attr('data-title');
        let yes_btn = $('.yes_del_btn');
        $('.title_del_div').html('Удалить задачу "' + title + '"?');

        yes_btn.off('click');
        yes_btn.on('click', function (){
            $.ajax({
                type: "POST",
                url: '/adm/address/delete',
                data: {'id' : id},
                success: function(data){
                    each_to_notification(data);
                    adr.remove();
                    $.modal.close();
                }
            })
        })
    })
}

function each_to_notification(data){
    $.each(data, function (index, value) {
        $('#result').append(value);
        close();
    });
}

function edit_status_and_foto(){
    let edit_btn = $('.edit_btn');
    edit_btn.off('click');
    edit_btn.on('click', function (){
        let id = $(this).attr('data-id');
        let task = $('.task' + id);
        let sch = $('.success_checker');
        let status_div = $('.status_span');
        let success_span = '<span class="badge badge-success"> Выполнено </span>';
        let secondary_span = '<span class="badge badge-secondary"> В процессе </span>';
        $('.input_file').val('');
        let imgs = '';
        let tadui = task.attr('data-usr-imgs');
        let iuf = $('.imgs_usr_feedback')

        if(tadui !== ''){
            let imgs_arr = splt(tadui);
            $.each(imgs_arr, function(index, img) {
                imgs += '<div class="img_edit_div"><img class="img_task small_size" src="/img/usr/' + img + '" alt="">' +
                    '<div class="div_cross" data-img-name="' + img + '"><i class="fas fa-times-circle"></i></div></div>'
            })
            iuf.html(imgs);
            full_img();
            del_img(imgs_arr, task, id, '/main/upd_imgs_task', 'data-usr-imgs');

        } else $(iuf).html('');
        add_to_db(id);

        if(parseInt(task.attr('data-status'))){

            sch.prop('checked', true);
            status_div.html(success_span);
        }
        else {
            sch.prop('checked', false);
            status_div.html(secondary_span);
        }
        status_changer(id, status_div, task, success_span, secondary_span, sch, '/main/status_changer');

    })
}
function status_changer(id, status_div, task, success_span, secondary_span, sch, path){

    sch.off("change");
    sch.on("change", function() {
        let status_td = task.find('.project-state');
        let status = 0;
        if (this.checked === true) {
            status_div.html(success_span)
            status_td.html(success_span)
            status = 1;
        } else if (this.checked === false) {
            status_div.html(secondary_span)
            status_td.html(secondary_span);
            status = 0;
        }

        $.ajax({
            type: "POST",
            url: path,
            data: {
                'id': id,
                'status': status
            },
            success: function (data) {
                each_to_notification(data);
                $('.position_worker').val(task.attr('data-status', status));
                set_del_overdue(task, status);
            }
        });

    })
}

function set_del_overdue(item, status){
        if (item.hasClass('overdue_task') && status === 1)item.removeClass('overdue_task');
        else if (status === 0 && date_now(true) > item.attr('data-date-exec'))item.addClass('overdue_task');
}



function add_to_db(id){
    let btn = $('.add_edit_btn');
    let task = $('.task' + id);
    btn.off('click');
    btn.on('click', function (){
        let new_imgs = '';
        let all_imgs = '';
        let html_imgs = '';
        let usr_imgs = task.attr('data-usr-imgs');
        let files = $("#input_file_usr")[0].files;
        if (window.FormData === undefined){
            alert('В вашем браузере FormData не поддерживается. Файлы не получиться передать.')
        } else {
            let fd = new FormData();
            $.each(files, function(key, file){
                fd.append('file[]', file);
                new_imgs += date_now() + '/' + file.name
                if(files.length > 1 && files.length-1 !== key) new_imgs += ',';
            });
            if(usr_imgs !== '' && new_imgs !== '')new_imgs = ',' + new_imgs;
            all_imgs = usr_imgs + new_imgs;

            fd.append('id', id);
            fd.append('usr_imgs', usr_imgs);


            $.ajax({
                type: "POST",
                url: '/main/upd_usr_imgs',
                cache: false,
                contentType: false,
                processData: false,
                data: fd,
                success: function(data){
                    each_to_notification(data);
                    task.attr('data-usr-imgs', all_imgs);
                    if(all_imgs !== ''){
                        let ai = splt(all_imgs);
                        $.each(ai, function(index, img) {
                            html_imgs += '<div class="img_edit_div"><img class="img_task small_size" src="/img/usr/' + img + '" alt="">' +
                                '<div class="div_cross" data-img-name="' + img + '"><i class="fas fa-times-circle"></i></div></div>'
                        })
                        $('.imgs_usr_feedback').html(html_imgs);
                        full_img();
                        del_img(ai, task, id, '/main/upd_imgs_task', 'data-usr-imgs');
                    }
                }
            });
        }
    })
}

function date_now(time=false){
    let date = new Date();
    let d = date.getDate() + '';
    let day = d.length === 1 ? '0' + d : d;
    let m = (date.getMonth() + 1)+'';
    let month = m.length === 1 ? '0' + m : m;
    let date_now = date.getFullYear() + '-' + month + '-' + day;
    let clock = '';
    if(time){
        let h = date.getHours() + '';
        let hour = h.length === 1 ? '0' + h : h;
        let min = date.getMinutes() + '';
        let minutes = min.length === 1 ? '0' + min : min;
        clock = ' ' + hour + ':' + minutes + ':' + '00';
    }
    return date_now + clock;
}


function each_to_usr_tasks(tasks){
    $.each(tasks, function (index, task) {

        let wrks_adrs = option_to_str(task.workers, task.adrs);
        let overdue = '';

        let status_str;
        if (task.status === '1') status_str = '<span class="badge badge-success">Выполнено</span>'
        else status_str = '<span class="badge badge-secondary">В процессе</span>'
        if(date_now(true) > task.date_execution && task.status === '0') overdue = ' overdue_task';

        $('.task_tbody').append(
            '<tr class="task' + task.id + overdue + '" data-title="' + task.title + '" data-description="' + task.description + '"' +
            ' data-workers="' + task.workers + '" data-adrs="' + task.adrs + '" data-status="' + task.status + '" data-usr-imgs="' + task.usr_imgs + '" data-imgs="' + task.imgs + '" data-date-exec="' + task.date_execution.slice(0, -3) + '"><td>' +
            task.id + '</td><td class="title_td">' + task.title + '</td><td class="date_execution">' + task.date_execution + '</td><td>' +
            '<select class="custom-select form-control-border border-width-2 workers_select" id="exampleSelectBorderWidth2">'
            + wrks_adrs[0] + '</select></td><td><select class="custom-select form-control-border border-width-2 adrs_select" id="exampleSelectBorderWidth2">' +
            wrks_adrs[1] + '</select></td><td class="project-state">' + status_str + '</td>' +
            '<td class="project-actions text-right"><a data-id="' + task.id + '" class="btn btn-primary btn-sm view_btn" href="#view_task" rel="modal:open">' +
            '<i class="fas fa-folder"></i> Показ.</a> <a data-id="' + task.id + '" class="btn btn-info btn-sm edit_btn" href="#edit_task" rel="modal:open">' +
            '<i class="fas fa-pencil-alt"></i> Изм.</a></td></tr>'
        );
    });
    edit_status_and_foto();
    view_task();

}