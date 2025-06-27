
<!-- jQuery -->
<script src="<?= PATH ?>/js/jquery.min.js"></script>
<script src="<?= PATH ?>/js/select2.full.min.js"></script>


<!-- AdminLTE App -->
<script src="<?= PATH ?>/js/adminlte.js"></script>
<script src="<?= PATH ?>/js/moment.min.js"></script>
<script src="<?= PATH ?>/js/daterangepicker.js"></script>
<script src="<?= PATH ?>/js/tempusdominus-bootstrap-4.min.js"></script>

<script src="<?= PATH ?>/js/jquery.modal.min.js"></script>
<script src="<?= PATH ?>/js/jcookie.min.js"></script>
<script src="<?= PATH ?>/js/function.js"></script>
<script src="<?= PATH ?>/js/main.js"></script>

<script>

    //Initialize Select2 Elements
    $('.select2').select2()


    var start = moment().subtract(29, 'days');
    var end = moment();
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
        startDate: start,
        endDate: end,
        timePicker: true,
        timePicker24Hour: true,
        timePickerIncrement: 30,
        locale: {
            format: 'YYYY/MM/DD HH:MM:ss '
        }
    })

    $('#reservationdatetime').datetimepicker({ icons: { time: 'far fa-clock'}, format: 'YYYY-MM-DD HH:mm' });
</script>
