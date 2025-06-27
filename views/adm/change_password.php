<?php require_once __DIR__ . '/../blocks/header.php' ?>

<div class="hold-transition login-page">
    <?php require_once __DIR__ . '/../blocks/notification.php' ?>
    <div class="login-box">

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Смена пароля</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="<?= PATH.'/adm/password/send_mail' ?>" method="post">
        <div class="card-body">
            <div class="form-group">
                <label for="exampleInputEmail1">Введите эл. почту</label>
                <input type="email" name="email" class="form-control" id="exampleInputEmail1" placeholder="Введите эл. почту" required>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Отправить</button>
        </div>
    </form>
</div>

    </div>
</div>
<?php require_once __DIR__ . '/../blocks/js_for_auth.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>