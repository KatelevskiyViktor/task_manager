
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <form action="<?= PATH ?>/adm/login/out">
                <input class="btn btn-block btn-primary" type="submit" value="выйти">
            </form>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= PATH ?>/adm/main" class="nav-link">
                        <i class="fas fa-home"></i>&nbsp;
                        <p>На главную</p>
                    </a>

                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-tasks"></i>&nbsp;
                         <p>Задачи
                             <i class="fas fa-angle-left right"></i>
                         </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= PATH ?>/adm/task/add" class="nav-link">
                                <i class="fas fa-thumbtack"></i>&nbsp;
                                <p>Добавить</p>
                            </a>
                        </li>

                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-users"></i>&nbsp;
                         <p>
                             Работники
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= PATH ?>/adm/worker/view" class="nav-link">
                                <i class="fas fa-eye"></i>
                                <p>&nbsp;Посмотреть \ Редактировать</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= PATH ?>/adm/worker/add" class="nav-link">
                                <i class="fas fa-user-plus"></i>&nbsp;
                                <p>Добавить</p>
                            </a>
                        </li>

                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-map-marked-alt"></i>&nbsp;
                        <p>
                             Адреса
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= PATH ?>/adm/address/view" class="nav-link">
                                <i class="fas fa-eye"></i>
                                <p>&nbsp;Посмотреть</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= PATH ?>/adm/address/add" class="nav-link">
                                <i class="fas fa-map-marker-alt"></i>
                                <p>&nbsp;Добавить</p>
                            </a>
                        </li>

                    </ul>
                </li>

            </ul>
        </nav>

        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
