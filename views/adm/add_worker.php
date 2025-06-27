<?php require_once __DIR__ . '/../blocks/header.php' ?>
<?php require_once __DIR__ . '/../blocks/notification.php' ?>
<?php /**
 * @var array $data
 */?>

<div class="wrapper">
    <?php require_once __DIR__ . '/../blocks/nav_bar.php' ?>
    <?php require_once __DIR__ . '/../blocks/main_sidebar.php' ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <div id="result">

        </div>
        <section class="content">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>ФИО</label>
                                <input class="form-control fio_worker" type="text" placeholder="Введите имя сотрудника...">
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Логин</label>
                                <input class="form-control login_worker" type="text" placeholder="Введите логин сотрудника...">
                            </div>
                            <!-- /.form-group -->
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Должность</label>
                                <input class="form-control position_worker" type="text" placeholder="Введите должность сотрудника...">
                            </div>
                            <!-- /.form-group -->
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label for="exampleInputPassword1">Пароль</label>
                                <input type="password" class="form-control password_worker" id="exampleInputPassword1" placeholder="Пароль">
                            </div>
                            <!-- /.form-group -->
                        </div>
                        <div class="col-12"></div>
                        <div>
                            <button type="button" class="btn btn-block btn-primary btn_add_worker">Добавить</button>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php require_once __DIR__ . '/../blocks/main_footer.php' ?>
</div>


<?php require_once __DIR__ . '/../blocks/js_for_add_worker.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>
