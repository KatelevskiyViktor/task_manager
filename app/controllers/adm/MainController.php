<?php

namespace app\controllers\adm;

use app\Controller;
use app\models\AdrsModel;
use app\models\TasksModel;
use app\models\WrksModel;

class MainController extends Controller
{

    public function index(): void
    {
        $_SESSION['date_end'] = date('Y-m-d H:i:s');
        $_SESSION['date_start'] = date('Y-m-d H:i:s',strtotime( '-1 month' , strtotime($_SESSION['date_end'])));
        $tasks = TasksModel::find_all(" where date_execution between '{$_SESSION['date_start']}' and '{$_SESSION['date_end']}' order by id desc limit 10");
        $wrks = WrksModel::find_all();
        $adrs = AdrsModel::find_all();
        $this->view->render(__DIR__ . '/../../../views/adm/main.php', compact('tasks', 'wrks', 'adrs'));

    }


}

