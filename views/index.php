<?php require_once __DIR__ . '/blocks/header.php' ?>

    <div class="hold-transition login-page">
        <?php require_once __DIR__ . '/blocks/notification.php' ?>
        <div class="login-box">
            <!-- /.login-logo -->
            <div class="card card-outline card-primary">
                <div class="card-header text-center">
                    <span class="h1">Вход в <b>Задачи</b></span>
                </div>
                <div class="card-body">
                    <p class="login-box-msg">Добро пожаловать в менеджер задач</p>

                    <form action="<?= PATH ?>/login/in" method="post">
                        <div class="input-group mb-3">
                            <input name="nik" id="nik" type="text" class="form-control" value="<?php if(isset($_SESSION['tmp_usr_nik'])) echo $_SESSION['tmp_usr_nik'];
                            elseif(isset($_COOKIE['nik'])) echo $_COOKIE['nik'];
                            else echo '';?>"
                                   placeholder="Логин" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-user"></span>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input name="password" id="password" type="password"
                                   value="<?php if(isset($_SESSION['tmp_usr_pass'])) echo $_SESSION['tmp_usr_pass'];
                                   elseif(isset($_COOKIE['password'])) echo $_COOKIE['password'];
                                   else echo '';?>"
                                   class="form-control" placeholder="Пароль" required>
                            <a class="see_pass_eye"></a>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span>
                                </div>
                            </div>
                        </div>
                        <input hidden type="text" name="hash" value="<?= password_hash(PASS, PASSWORD_DEFAULT); ?>">
                        <div class="row">
                            <div class="col-8">
                                <div class="icheck-primary">
                                    <input type="checkbox" id="remember" name="remember">
                                    <label for="remember">
                                        Запомнить меня
                                    </label>
                                </div>
                            </div>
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
<?php require_once __DIR__ . '/blocks/js_for_auth.php' ?>
<?php require_once __DIR__ . '/blocks/footer.php' ?>