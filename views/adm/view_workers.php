<?php require_once __DIR__ . '/../blocks/header.php' ?>
<?php require_once __DIR__ . '/../blocks/notification.php' ?>
<?php /**
 * @var array $data
 */?>

    <div class="wrapper">
        <?php require_once __DIR__ . '/../blocks/nav_bar.php' ?>
        <?php require_once __DIR__ . '/../blocks/main_sidebar.php' ?>
        <div class="content-wrapper">
            <div id="result">

            </div>
            <!-- Main content -->
            <section class="content col-sm-7">
                <div class="card">
                    <div class="card-body p-0 task-table">
                        <table class="table table-striped projects">
                            <thead>
                            <tr>
                                <th style="width: 1%">
                                    №
                                </th>
                                <th style="width: 20%">
                                    ФИО
                                </th>
                                <th style="width: 10%">
                                   Должность
                                </th>

                                <th style="width: 20%">
                                </th>
                            </tr>
                            </thead>
                            <tbody  class="wrks_tbody">
                            <?php foreach ($data['wrks'] as $wrk): ?>
                                <tr class="worker<?= $wrk->id ?>" data-fio="<?= $wrk->fio ?>"
                                    data-position="<?= $wrk->post ?>"
                                    data-login="<?= $wrk->nik ?>">
                                    <td>
                                        <?= $wrk->id ?>
                                    </td>
                                    <td class="view_worker_fio">
                                        <a>
                                            <?= $wrk->fio  ?>
                                        </a>

                                    </td>
                                    <td class="view_worker_post">
                                        <?= $wrk->post  ?>
                                    </td>
                                   
                                    <td>
                                        <a data-id="<?= $wrk->id ?>" class="btn btn-info btn-sm edit_btn" href="#edit_task" rel="modal:open">
                                            <i class="fas fa-pencil-alt">
                                            </i>
                                            Изм.
                                        </a>
                                        <a data-id="<?= $wrk->id ?>" class="btn btn-danger btn-sm del_btn" href="#del_task" rel="modal:open">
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
    <div id="edit_task" class="modal">
        <div class="col-12">
            <div class="form-group">
                <label>ФИО</label>
                <input class="form-control fio_worker" name="fio_task" type="text" placeholder="Введите ФИО работника...">
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <label>Должность</label>
                <input class="form-control position_worker" name="position_worker" type="text" placeholder="Введите должность работника...">
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <label>Логин</label>
                <input class="form-control login_worker" name="login_worker" type="text" placeholder="Введите логин работника...">
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <label>Пароль</label>
                <input class="form-control password_worker" name="password_worker" type="password" placeholder="Введите пароль работника...">
            </div>
        </div>

        <div class="col-12"></div>
        <div class="add_edit_btn">
            <button type="button" class="btn btn-block btn-primary btn_add_worker">Добавить</button>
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

<?php require_once __DIR__ . '/../blocks/js_for_view_workers.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>