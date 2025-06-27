$(document).ready(function() {
    get_data_on_date();
    more('.btn-more',10, {'start_from' : 10}, '/adm/main/more');
    search();
    found_by('.select-adrs');
    found_by('.select-wrks');
    view_task();
    edit_task();
    del_task();


})
