<?php require_once __DIR__ . '/blocks/header_usr.php' ?>
<?php require_once __DIR__ . '/blocks/notification.php' ?>
<?php /**
 * @var array $data
 */?>

    <div class="wrapper">
            <?php require_once __DIR__ . '/blocks/nav_bar_usr.php' ?>
            <?php require_once __DIR__ . '/blocks/main_sidebar_usr.php' ?>
        <div id="result">

        </div>
        <div class="content-wrapper">
                <!-- Main content -->
            <section class="content">
                    <div class="card">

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
                                            data-usr-imgs="<?= $task->usr_imgs ?>"
                                            data-status="<?= $task->status ?>"
                                            data-date-exec="<?= $task->date_execution ?>">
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
            <?php require __DIR__ . '/blocks/main_footer.php' ?>
    </div>
    <div id="view_task" class="modal">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Название задачи</label>
                                    <p class="modal-title"></p>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Адреса</label>
                                    <p class="modal-adrs"></p>
                                </div>
                                <!-- /.form-group -->
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label>Работники</label>
                                    <p class="modal-wrkrs"></p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Описание</label>
                                    <p class="modal-description"></p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Изображения</label>

                                    <div class="modal-imgs"></div>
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
                <div class="del_img">

                    <div class="imgs_usr_feedback">

                    </div>
                </div>
                <div class="add_img">
                    <div class="form-group">
                        <label>Добавить</label>
                        <input type="file" class="input_file" id="input_file_usr" name="files[]" multiple="multiple" accept="image/png, image/jpeg">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12"></div>
        <div class="add_edit_btn">
            <button type="button" class="btn btn-block btn-primary">Добавить</button>
        </div>



    </div>




<?php require_once __DIR__ . '/blocks/js_for_main_usr.php' ?>
<?php require_once __DIR__ . '/blocks/footer.php' ?>