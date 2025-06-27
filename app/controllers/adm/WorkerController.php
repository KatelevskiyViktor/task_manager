<?php

namespace app\controllers\adm;

use app\Controller;
use app\ErrorHandler;
use app\models\WrksModel;

class WorkerController extends Controller
{
    public function add(): void
    {
        $this->view->render(__DIR__ . '/../../../views/adm/add_worker.php');
    }

    public function view(): void
    {
        $wrks = WrksModel::find_all(' order by id desc limit 5');
        $this->view->render(__DIR__ . '/../../../views/adm/view_workers.php', compact('wrks'));
    }

    public function save()
    {
        $notification = [];
        $worker = new WrksModel();
        $worker->nik = clean($_POST['login']);
        $worker->fio = clean($_POST['fio']);
        $worker->post = clean($_POST['position']);
        $worker->password = clean($_POST['password']);

        if(!$worker->nik || !$worker->fio || !$worker->post || !$worker->password){
            $notification[] = error_msg('Поля: "ФИО", "Логин", "Должность", "Пароль" - обязательны к заполнению!');
            info($notification);
        }
        elseif (WrksModel::find_by_some_column($worker->nik, 'nik'))
        {
            $notification[] = error_msg('Такой логин уже есть в базе. Логин не должен повторяться.');
            info($notification);
        }
        else
        {
            $worker->password = password_hash($worker->password, PASSWORD_DEFAULT);
            $res = $worker->insert();
            if($res) $notification[] = success_msg('Запись добавлена!');
            else $notification[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        }
        info($notification);
    }

    public function save_edited(): void
    {
        $notification = [];
        $worker = new WrksModel();
        $worker->nik = clean($_POST['login']);
        $worker->fio = clean($_POST['fio']);
        $worker->post = clean($_POST['position']);
        $pass = clean($_POST['password']);
        $id = (int)clean($_POST['id']);
        $login = WrksModel::find_by_some_column($worker->nik, 'nik');
        $login_id = $id;
        if($login){
            $login_id = $login[0]->id;
        }


        if(!$worker->nik || !$worker->fio || !$worker->post){
            $notification[] = error_msg('Поля: "ФИО", "Логин", "Должность" - обязательны к заполнению!');
            info($notification);
        }
        elseif ($login_id != $id)
        {
            $notification[] = error_msg('Такой логин уже есть в базе у другого работника. Логин не должен повторяться.');
            info($notification);
        }
        else
        {
            if(!$pass) {$data = ["nik" => $worker->nik, 'lst_upd' => date("Y-m-d H:i:s"), 'fio' => $worker->fio,
                'post' => $worker->post, 'id' => $id];
                $notification[] = success_msg('Вы не указали новый пароль, поэтому он не был изменён!');
            }
            else
            {
                $worker->password = password_hash($pass,PASSWORD_DEFAULT);
                $data = ['nik' => $worker->nik, 'lst_upd' => date("Y-m-d H:i:s"), 'fio' => $worker->fio,
                    'post' => $worker->post, 'password' =>  $worker->password, 'id' => $id];
            }
            $res = (new WrksModel())->upd_flx($data, 'wrks');
            if($res) $notification[] = success_msg('Запись обновлена!');
            else $notification[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
            info($notification);
        }
    }

    public function delete(): void
    {
        $notification = [];
        $id = clean($_POST['id']);
        $res = (new WrksModel())->delete($id, 'wrks');
        if ($res) $notification[] = success_msg('Работник удалён!');
        else $notification[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($notification);
    }

    public function more_wrks(): void
    {
        if (isset($_POST['start_from'])){
            $start_from = clean($_POST['start_from']);
            $wrks = WrksModel::find_all(" order by id desc limit {$start_from}, 5");
            echo json_encode($wrks);
        } else {
            ErrorHandler::notification('Location: /adm/main', 'Понюхай енотовую жопу, снова фетишист =)', 'err');
        }
    }
}