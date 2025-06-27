<?php require_once __DIR__ . '/../blocks/header.php' ?>

<div class="hold-transition login-page">
    <?php require_once __DIR__ . '/../blocks/notification.php' ?>
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <span class="h1">Введите новый <b>пароль</b></span>
            </div>
            <div class="card-body">

                <form action="<?= PATH ?>/adm/password/save_new_password" method="post">
                    <div class="input-group mb-3">
                        <input name="password" id="password" type="password" class="form-control" placeholder="Пароль" required>
                        <a class="see_pass_eye"></a>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input name="password_rep" id="password_rep" type="password" class="form-control" placeholder="Подтвердите пароль" required>
                        <a class="see_pass_eye_sec"></a>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Вход</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>




            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>
<?php require_once __DIR__ . '/../blocks/js_for_pass.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>
