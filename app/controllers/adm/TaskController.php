<?php

namespace app\controllers\adm;

use app\Controller;
use app\models\AdrsModel;
use app\models\TasksModel;
use app\models\WrksModel;

class TaskController extends Controller
{
    public static $column = 'imgs';
    public static $notif = 'Запись добавлена!';

    public function add()
    {
        $wrks = WrksModel::find_all();
        $adrs = AdrsModel::find_all();
        $this->view->render(__DIR__ . '/../../../views/adm/add_task.php', compact('wrks', 'adrs'));
    }

    public function save()
    {
        $data_names = [];
        $data = [];
        $task = new TasksModel();
        $task->title = clean($_POST['title']);
        $task->description = clean($_POST['desctn']);
        $task->date_execution = clean($_POST['date']);
        $task->adrs = clean($_POST['adrs']);
        $task->workers = clean($_POST['wrks']);
        if(!$task->adrs || !$task->workers || !$task->title || !$task->date_execution){
            $data[] = error_msg('Поля: "Название задачи", "Адреса", "Работники", "Дата\время исполнения" - обязательны к заполнению!');
            info($data);
        }
        $task->imgs = null;
        if(isset($_FILES['file'])) {
            $data_names = $this->add_file($_FILES['file']);
            $task->imgs = arr_to_str($data_names[0]);
            $data[] = $data_names[1];
        }
        $res = $task->insert();
        if($res) $data[] = success_msg('Запись добавлена');
        else $data[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($data);
    }



    public function upd_task()
    {
        $data_names = [];
        $data = [];
        $new_imgs = '';
        $title = clean($_POST['title']);
        $description = clean($_POST['desctn']);
        $adrs = clean($_POST['adrs']);
        $wrks = clean($_POST['wrks']);
        $imgs = clean($_POST['imgs']);
        $de = clean($_POST['date_exec']);
        $id = clean($_POST['id']);
        if(!$adrs || !$wrks || !$title){
            $data[] = error_msg('Поля: "Название задачи", "Адреса", "Работники" - обязательны к заполнению!');
            info($data);
        }
        if(isset($_FILES['file'])) {
            $data_names = $this->add_file($_FILES['file']);
            $new_imgs = arr_to_str($data_names[0]);
            $data[] = $data_names[1];
        }
        if($new_imgs !== '' && $imgs !== '')$new_imgs = ','.$new_imgs;
        $res = (new TasksModel())->upd_flx(['imgs' => $imgs . $new_imgs, 'lst_upd' => date("Y-m-d H:i:s"),
            'id' => $id, 'title' => $title, 'description' => $description, 'workers' => $wrks, 'adrs' => $adrs, 'date_execution' => $de], 'tasks');
        if($res) $data[] = success_msg('Запись добавлена');
        else $data[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($data);
    }

    public function del_task()
    {
        $imgs = clean($_POST['imgs']);
        $usr_imgs = clean($_POST['usr_imgs']);

        $notif_data = [];
        if($usr_imgs){
            $del_usr_imgs = str_to_arr($usr_imgs);
            foreach ($del_usr_imgs as $usr_img) {
                $notif_data[] = $this->del_file($usr_img);
            }
        }

        if ($imgs) {
            $del_imgs = str_to_arr($imgs);
            foreach ($del_imgs as $img) {
                $notif_data[] = $this->del_file($img, true);
            }

        }

        $id = clean($_POST['id']);
        $res = (new TasksModel())->delete($id, 'tasks');
        if ($res) $notif_data[] = success_msg('Запись удалена!');
        else $notif_data[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($notif_data);
    }

}