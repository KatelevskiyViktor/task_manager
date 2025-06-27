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
                                <label>Адрес</label>
                                <input class="form-control added_address" type="text" placeholder="Введите адрес...">
                            </div>
                        </div>



                        <div class="col-12"></div>
                        <div class="btn_add_task">
                            <button type="button" class="btn btn-block btn-primary btn_add_address">Добавить</button>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php require_once __DIR__ . '/../blocks/main_footer.php' ?>
</div>


<?php require_once __DIR__ . '/../blocks/js_for_addresses.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>
