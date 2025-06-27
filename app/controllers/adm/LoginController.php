<?php
//vQ5cgNO$
namespace app\controllers\adm;

use app\Controller;
use app\ErrorHandler;
use app\models\LoginModel;

class LoginController extends Controller
{
    public function index(): void
    {
        $this->view->render(__DIR__ . '/../../../views/adm/auth.php');
    }


    public function in(): void
    {
        $check_array = ['email', 'password'];
        if(!array_diff($check_array, array_keys($_POST))){
            $userdata = new LoginModel();
            $userdata->email = $_SESSION['tmp_adm_email'] = clean($_POST['email']);
            $userdata->pass = $_SESSION['tmp_adm_pass'] = clean($_POST['password']);
            $user = $userdata::find_all(' WHERE email=:email', [':email'=>$userdata->email]);
            if (!$user) {
                ErrorHandler::notification('Location: /adm', 'Такого пользователя нет!', 'err');
            }else $user = $user[0];

            if ($user && password_verify($userdata->pass,$user->pass))
            {
                unset($_SESSION['tmp_adm_email']);
                if (password_needs_rehash($user->pass, PASSWORD_DEFAULT)) {
                    $newHash = password_hash($userdata->pass, PASSWORD_DEFAULT);
                    $userdata->id = $user->id;
                    $userdata->lst_upd = date('Y-m-d H:i:s');
                    $userdata->pass = $newHash;
                    $userdata->update();

                }
                $_SESSION['adm_email'] = $user->email;
                ErrorHandler::notification('Location: /adm/main', '', 'succ');

            } else {
                ErrorHandler::notification('Location: /adm', 'Пароль не верен!', 'err');
            }
        } else {
            ErrorHandler::notification('Location: /adm',
                'В посланной форме имеются лишние данные!', 'err');
        }

    }

    public function out()
    {
        unset($_SESSION['adm_email']);
        ErrorHandler::notification('Location: /adm');
    }

}