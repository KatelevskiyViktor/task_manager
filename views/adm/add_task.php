<?php require_once __DIR__ . '/../blocks/header.php' ?>
<?php require_once __DIR__ . '/../blocks/notification.php' ?>
<?php /**
 * @var array $data
 */?>



<div class="wrapper">
    <?php require_once __DIR__ . '/../blocks/nav_bar.php' ?>
    <?php require_once __DIR__ . '/../blocks/main_sidebar.php' ?>
    <div id="result">

    </div>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
            <section class="content">
                <div class="card">
                    <div class="card-header">
                        <div class="row task_inpt">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Название задачи</label>
                                    <input class="form-control title_task" name="title_task" type="text" placeholder="Введите название задачи...">
                                </div>
                            </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Адреса</label>
                                <div class="select2-purple">
                                    <select class="select2 select-adrs" name multiple="multiple" data-placeholder="Выберете адрес" data-dropdown-css-class="select2-purple" style="width: 100%;">
                                        <?php foreach ($data['adrs'] as $adr): ?>
                                            <option data-id="<?= $adr->id ?>"><?= $adr->title ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <!-- /.form-group -->
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label>Работники</label>
                                <select class="select2 select-wrks" multiple="multiple" data-placeholder="Выберете работника" style="width: 100%;">
                                    <?php foreach ($data['wrks'] as $wrk): ?>
                                        <option data-id="<?= $wrk->id ?>"><?= $wrk->fio.' ('.$wrk->post.')' ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label>Дата\время исполнения:</label>
                                    <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#reservationdatetime"/>
                                        <div class="input-group-append" data-target="#reservationdatetime" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                        </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label>Описание</label>
                                    <textarea class="form-control desctn_task" rows="3" placeholder="Напишите подробности..."></textarea>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <input type="file" class="input_file" id="input_file_adm" name="files[]" multiple="multiple" accept="image/png, image/jpeg">
                                </div>
                            </div>
                            <div class="col-12"></div>
                            <div class="btn_add_task">
                                <button type="button" class="btn btn-block btn-primary">Добавить</button>
                            </div>

                    </div>
                    </div>
                </div>
            </section>
        </div>

    <?php require_once __DIR__ . '/../blocks/main_footer.php' ?>
</div>


<?php require_once __DIR__ . '/../blocks/js_for_tasks.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>
