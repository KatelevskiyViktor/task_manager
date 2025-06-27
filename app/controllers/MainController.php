<?php

namespace app\controllers;

use app\Controller;
use app\ErrorHandler;
use app\models\TasksModel;

class MainController extends Controller
{
    public static $column = 'usr_imgs';
    public static $notif = 'Фотоотчёт обновлён!';


    public function index(): void
    {
        $tasks = TasksModel::find_all(" where workers like '%{$_SESSION['usr_fio']}%' order by id desc limit 5");
        $this->view->render(__DIR__ . '/../../views/main.php', compact('tasks'));

    }



    public function upd_usr_imgs()
    {
        $data_names = [];
        $data = [];
        $new_imgs = '';
        $usr_imgs = clean($_POST['usr_imgs']);
        $id = clean($_POST['id']);
        if(isset($_FILES['file'])) {
            $data_names = $this->add_file($_FILES['file'], '/usr/');
            $new_imgs = arr_to_str($data_names[0]);
            $data[] = $data_names[1];
        }
        if($new_imgs !== '' && $usr_imgs !== '')$new_imgs = ','.$new_imgs;
        $res = (new TasksModel())->upd_flx(['usr_imgs' => $usr_imgs . $new_imgs, 'lst_upd' => date("Y-m-d H:i:s"),
            'id' => $id], 'tasks');
        if($res) $data[] = success_msg('Фотоотчёт добавлен!');
        else $data[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($data);
    }

    public function more_task()
    {
        if (isset($_POST['start_from'])){
            $start_from = clean($_POST['start_from']);
            $tasks = TasksModel::find_all(" where workers like '%{$_SESSION['usr_fio']}%' order by id desc limit {$start_from}, 5");
            echo json_encode($tasks);
        } else {
            ErrorHandler::notification('Location: /main', 'Понюхай енотовую жопу, снова фетишист =)', 'err');
        }
    }


}