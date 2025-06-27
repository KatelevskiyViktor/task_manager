<?php

namespace app\controllers\adm;

use app\Controller;
use app\ErrorHandler;
use app\models\LoginModel;

class PasswordController extends Controller
{
    public function index()
    {
        $this->view->render(__DIR__ . '/../../../views/adm/change_password.php');
    }

    public function send_mail()
    {
        $email = clean($_POST['email']);
        $user = LoginModel::find_by_some_column($email, 'email');

        if ($user)
        {
            $token = sha1(uniqid($user[0]->email, true));
            $tstamp = $_SERVER['REQUEST_TIME'];
            $id = $user[0]->id;

            $res = (new LoginModel())->upd_flx(['token' => $token, 'id' => $id, 'tstamp' => $tstamp, 'last_upd' => date('Y-m-d H:i:s')], 'adm');
            if ($res)
            {
                $url = PATH . "/adm/password/change_password?token=$token";

                $message = "Здравствуйте, вот ваша ссылка для смены пароля:\n$url";
                $headers = "From: uko51.ru\r\n";
                mail($email, "Смена пароля", $message, $headers);
                ErrorHandler::notification('Location: /adm', 'Проверьте свой почтовый ящик. Письмо отправлено.', 'succ');
            }
            else
                ErrorHandler::notification('Location: ' . $_SERVER['HTTP_REFERER'], 'Не получилось создать ссылку. Попробуйте ещё раз', 'err');

        }
        else ErrorHandler::notification('Location: /adm/password', 'Пользователя с такой почтой нет в БД!', 'err');
    }

    public function change_password()
    {
        $delta = 86400;
        $token = clean($_GET['token']);
        $user = LoginModel::find_by_some_column($token, 'token');
        if (!$user || ($_SERVER["REQUEST_TIME"] - $user[0]->tstamp > $delta))
            ErrorHandler::notification('Location: ' . PATH. '/adm', 'Время жизни ссылки истекло. Либо ссылка не верна.', 'err');
        else{
            $_SESSION['user_id'] = $user[0]->id;
            $this->view->render(__DIR__ . '/../../../views/adm/change_pass_form.php');
        }
    }

    public function save_new_password()
    {
        $pass = clean($_POST['password']);
        $pass_rep = clean($_POST['password_rep']);
        if($pass != $pass_rep)
            ErrorHandler::notification('Location: ' . $_SERVER['HTTP_REFERER'], 'Пароли не совпадают.', 'err');
        else
        {
            $password = password_hash(clean($_POST['password']), PASSWORD_DEFAULT);
            $id = $_SESSION['user_id'];
            $res = (new LoginModel())->upd_flx(['id' => $id, 'pass' => $password, 'token' => ''], 'adm');
            if ($res)
            {
                session_unset();
                ErrorHandler::notification('Location: /adm', 'Пароль обновлён!', 'succ');
            }
            else
                ErrorHandler::notification('Location: /adm/password', 'Пароль не удалось обновить! Попробуйте ещё раз.', 'err');
        }

    }
}