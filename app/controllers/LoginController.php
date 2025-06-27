<?php

namespace app\controllers;

use app\Controller;
use app\ErrorHandler;
use app\models\UloginModel;

class LoginController extends Controller
{
    public function index(): void
    {
        $this->view->render(__DIR__ . '/../../views/index.php');
    }
    public function in(): void
    {
        $check_array = ['nik', 'password'];
        if(!array_diff($check_array, array_keys($_POST))){
            $userdata = new ULoginModel();
            $userdata->nik = $_SESSION['tmp_usr_nik'] = clean($_POST['nik']);
            $userdata->password = $_SESSION['tmp_usr_pass'] = clean($_POST['password']);
            $user = $userdata::find_all(' WHERE nik=:nik', [':nik'=>$userdata->nik]);
            if (!$user) {
                ErrorHandler::notification('Location: /', 'Такого пользователя нет!', 'err');
            } else $user = $user[0];

            if (password_verify($userdata->password,$user->password))
            {
                unset($_SESSION['tmp_usr_nik']);
                unset($_SESSION['tmp_usr_pass']);
                if (password_needs_rehash($user->password, PASSWORD_DEFAULT)) {
                    $newHash = password_hash($userdata->password, PASSWORD_DEFAULT);
                    $userdata->id = $user->id;
                    $userdata->lst_upd = date('Y-m-d H:i:s');
                    $userdata->password = $newHash;
                    $userdata->update();

                }
                $_SESSION['usr_nik'] = $user->nik;
                $_SESSION['usr_fio'] = $user->fio;
                ErrorHandler::notification('Location: /main', '', 'succ');

            } else {
                ErrorHandler::notification('Location: /', 'Пароль не верен!', 'err');
            }
        } else {
            ErrorHandler::notification('Location: /',
                'В посланной форме имеются лишние данные!', 'err');
        }

    }

    public function out()
    {
        unset($_SESSION['usr_nik']);
        unset($_SESSION['usr_fio']);
        ErrorHandler::notification('Location: /');
    }
}