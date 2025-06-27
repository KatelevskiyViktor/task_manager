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
        <div class="content-wrapper">
                <!-- Main content -->
            <section class="content">
                    <div class="card">
                        <div class="card-header">


                            <div class="form-group">
                                <label>Укажите временной диапазон:</label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-clock"></i></span>
                                    </div>
                                    <input type="text" class="form-control float-right date-input" id="reservationtime">
                                </div>
                                <!-- /.input group -->
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <div class="form-group">
                                        <label>Адреса</label>
                                        <div class="select2-purple">
                                            <select class="select2 select-adrs" multiple="multiple" data-placeholder="Выберете адрес" data-dropdown-css-class="select2-purple" style="width: 100%;">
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
                            </div>


                        </div>
                        <div class="card-body p-0 task-table">
                            <table class="table table-striped projects">
                                <thead>
                                    <tr>
                                        <th style="width: 1%">
                                            №
                                        </th>
                                        <th style="width: 10%">
                                            Название задачи
                                        </th>
                                        <th style="width: 10%">
                                            Дата
                                        </th>
                                        <th style="width: 15%">
                                            Участника
                                        </th>
                                        <th style="width: 15%">
                                            Адрес
                                        </th>

                                        <th style="width: 8%" class="text-center">
                                            Выполнение
                                        </th>
                                        <th style="width: 20%">
                                        </th>
                                    </tr>
                                </thead>
                                <tbody  class="task_tbody">
                                    <?php foreach ($data['tasks'] as $task): ?>
                                    <?php $date_exec = substr($task->date_execution, 0, -3); ?>
                                        <tr class="<?= date("Y-m-d H:i:s") > $task->date_execution && !$task->status ? 'overdue_task':''; ?> task<?= $task->id ?>" data-title="<?= $task->title ?>"
                                            data-description="<?= $task->description ?>"
                                            data-workers="<?= $task->workers ?>"
                                            data-adrs="<?= $task->adrs ?>"
                                            data-imgs="<?= $task->imgs ?>"
                                            data-date-exec="<?= $date_exec ?>"
                                            data-usr-imgs="<?= $task->usr_imgs ?>"
                                            data-status="<?= $task->status ?>">
                                            <td>
                                                <?= $task->id ?>
                                            </td>
                                            <td class="title_td">
                                                    <?= $task->title  ?>
                                            </td>
                                            <td class="date_execution">
                                                    <?= $date_exec ?>
                                            </td>
                                            <td>
                                                <select class="custom-select form-control-border border-width-2 workers_select" id="exampleSelectBorderWidth2">
                                                    <?php foreach (splt($task->workers) as $worker): ?>
                                                        <option data-id="<?= $worker[0] ?>"><?= $worker[1] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="custom-select form-control-border border-width-2 adrs_select" id="exampleSelectBorderWidth2">
                                                    <?php foreach (splt($task->adrs) as $adr): ?>
                                                        <option data-id="<?= $adr[0] ?>"><?= $adr[1] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td class="project-state">
                                                <?php if($task->status):  ?>
                                                    <span class="badge badge-success">Выполнено</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">В процессе</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="project-actions text-right">
                                                <a data-id="<?= $task->id ?>" class="btn btn-primary btn-sm view_btn" href="#view_task" rel="modal:open">
                                                    <i class="fas fa-folder">
                                                    </i>
                                                    Показ.
                                                </a>
                                                <a data-id="<?= $task->id ?>" class="btn btn-info btn-sm edit_btn" href="#edit_task" rel="modal:open">
                                                    <i class="fas fa-pencil-alt">
                                                    </i>
                                                    Изм.
                                                </a>
                                                <a data-id="<?= $task->id ?>" class="btn btn-danger btn-sm del_btn" href="#del_task" rel="modal:open">
                                                    <i class="fas fa-trash"></i>
                                                    Удал.
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>


                        </div>
                        <!-- /.card-body -->

                    </div>
                    <div class="div-btn-more">
                        <button type="button" class="btn btn-primary btn-more">Показать ещё</button>
                    </div>

                </section>
                <!-- /.content -->

        </div>
            <!-- /.content-wrapper -->
            <?php require __DIR__ . '/../blocks/main_footer.php' ?>
    </div>
    <div id="view_task" class="modal">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Название задачи:</label>
                                    <p class="modal-title"></p>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label>Адреса:</label>
                                    <p class="modal-adrs"></p>
                                </div>
                                <!-- /.form-group -->
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Работники:</label>
                                    <p class="modal-wrkrs"></p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Дата:</label>
                                    <p class="modal-date-exec"></p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Описание:</label>
                                    <p class="modal-description"></p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Изображения:</label>

                                    <div class="modal-imgs"></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Фотоотчёт от исполнителей:</label>

                                    <div class="modal-usr-imgs"></div>
                                </div>
                            </div>




    </div>
    <div id="edit_task" class="modal">
        <div class="col-12">
            <div class="form-group">
                <label class="toggle">
                    <input class="toggle-checkbox success_checker" type="checkbox">
                    <div class="toggle-switch"></div>
                    <div class="status_span">
                        <span class="badge badge-secondary">В процессе</span>
                    </div>
                </label>

                <hr>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <label>Название задачи</label>
                <input class="form-control title_task" name="title_task" type="text" data-id-edit-task="" placeholder="Введите название задачи...">
            </div>
        </div>

        <div class="col-12">
            <div class="form-group">
                <label>Адреса</label>
                <div class="select2-purple">
                    <select class="select2 select-adrs-edit" multiple="multiple" data-placeholder="Выберете адрес" data-dropdown-css-class="select2-purple" style="width: 100%;">
                        <?php foreach ($data['adrs'] as $adr): ?>
                            <option value="<?= $adr->title ?>" class="edit_adrs" data-id="<?= $adr->id ?>"><?= $adr->title ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <!-- /.form-group -->
        </div>
        <div class="col-12">
            <div class="form-group">
                <label>Работники</label>
                <select class="select2 select-wrks-edit" multiple="multiple" data-placeholder="Выберете работника" style="width: 100%;">
                    <?php foreach ($data['wrks'] as $wrk): ?>
                        <option value="<?= $wrk->fio.' ('.$wrk->post.')' ?>" class="edit_wrkrs" data-id="<?= $wrk->id ?>"><?= $wrk->fio.' ('.$wrk->post.')' ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <label>Описание</label>
                <textarea class="form-control desctn_task" rows="3" placeholder="Напишите подробности..."></textarea>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <label>Дата\время исполнения:</label>
                <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                    <input type="text" class="form-control datetimepicker-input date_exec_edit" data-target="#reservationdatetime"/>
                    <div class="input-group-append" data-target="#reservationdatetime" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <div class="del_img">
                    <label>Изображения</label>
                    <div class="edit-imgs">

                    </div>
                </div>
                <div class="add_img">
                    <div class="form-group">
                        <input type="file" class="input_file" id="input_file_adm" name="files[]" multiple="multiple" accept="image/png, image/jpeg">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12"></div>
        <div class="add_edit_btn">
            <button type="button" class="btn btn-block btn-primary">Добавить</button>
        </div>



    </div>

    <div id="del_task" class="modal">
       <div class="title_del_div">

       </div>
        <div class="buttons_del">
            <a href="#" rel="modal:close" class="btn btn-block btn-success btn-sm">Нет</a>
            <button type="button" class="btn btn-block btn-danger btn-sm yes_del_btn">Да</button>
        </div>

    </div>


<?php require_once __DIR__ . '/../blocks/js_for_main.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>