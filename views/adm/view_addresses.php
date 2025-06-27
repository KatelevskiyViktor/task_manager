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
                                Адрес
                            </th>
                            <th style="width: 20%">
                            </th>
                        </tr>
                        </thead>
                        <tbody class="adrs_tbody">
                        <?php foreach ($data['adrs'] as $adr): ?>
                            <tr class="adr<?= $adr->id ?>" data-title="<?= $adr->title ?>">
                                <td>
                                    <?= $adr->id ?>
                                </td>
                                <td class="view_adr_title">
                                    <a>
                                        <?= $adr->title  ?>
                                    </a>

                                </td>


                                <td>
                                    <a data-id="<?= $adr->id ?>" class="btn btn-info btn-sm edit_btn" href="#edit_adr" rel="modal:open">
                                        <i class="fas fa-pencil-alt">
                                        </i>
                                        Изм.
                                    </a>
                                    <a data-id="<?= $adr->id ?>" class="btn btn-danger btn-sm del_btn" href="#del_adr" rel="modal:open">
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
    </div>

    <?php require_once __DIR__ . '/../blocks/main_footer.php' ?>
</div>
<div id="edit_adr" class="modal">
    <div class="col-12">
        <div class="form-group">
            <label>Адрес</label>
            <input class="form-control title_adr" name="fio_task" type="text" placeholder="Введите aдрес...">
        </div>
    </div>
    <div class="col-12"></div>
    <div class="add_edit_btn">
        <button type="button" class="btn btn-block btn-primary btn_edit_adr">Добавить</button>
    </div>



</div>

<div id="del_adr" class="modal">
    <div class="title_del_div">

    </div>
    <div class="buttons_del">
        <a href="#" rel="modal:close" class="btn btn-block btn-success btn-sm">Нет</a>
        <button type="button" class="btn btn-block btn-danger btn-sm yes_del_btn">Да</button>
    </div>

</div>


<?php require_once __DIR__ . '/../blocks/js_for_view_adr.php' ?>
<?php require_once __DIR__ . '/../blocks/footer.php' ?>
