<?php

namespace app;

class Router
{
    public static function dispatch(): void
    {
        $url = trim(urldecode($_SERVER['QUERY_STRING']), '/');
        $query = explode('/', $url, 3);
        $act = '';
        $ctrl = 'login';
        $count = count($query);

        if (!empty($_SESSION['adm_email']) && $query[0] == 'adm') {
            if ($count == 2) $ctrl = $query[1];
            elseif ($count == 3) {
                $ctrl = $query[1];
                $act = $query[2];
            } else {
                $ctrl = 'main';
            }
            self::connector($ctrl, 1, $act);
        } elseif (!empty($_SESSION['usr_nik']) && $query[0] !== 'adm') {
            if ($count == 1 && $query[0] !== '') $ctrl = $query[0];
            elseif ($count == 2) {
                $ctrl = $query[0];
                $act = $query[1];
            } else {
                $ctrl = 'main';
            }
            self::connector($ctrl, 0, $act);
        } elseif ($query[0] == '') {
            self::connector($ctrl, 0, $act);
        } else {
            if ($query[0] == 'adm') {
                if ($count == 3)
                {
                    if (password_verify(PASS, $_POST['hash'] ?? ''))$act = 'in';
                    elseif (isset($_GET['token']) && $query[1] == 'password')
                    {

                        $ctrl = 'password';
                        $act = explode('&', $query[2], 2)[0];

                    }
                    else
                    {
                        $ctrl = 'password';
                        $act = $query[2];
                    }

                }
                else if($count == 2 && $query[1] == 'password') $ctrl = 'password';

                self::connector($ctrl, 1, $act);
            } else {
                if ($count == 2 && password_verify(PASS, $_POST['hash'] ?? '')) {
                    $act = 'in';
                }
                self::connector($ctrl, 0, $act);
            }

        }
    }

    public static function connector($ctrl, $adm, $act): void
    {
        $ctrl = ucfirst($ctrl) . 'Controller';
        $path = 'app\controllers\\';
        if($adm) $path = 'app\controllers\adm\\';
        if(class_exists($path . $ctrl)){
            $class = $path . $ctrl;
            if(method_exists($class, $act))(new $class())->$act();
            else (new $class())->index();
        } else echo 'Не шали! =*';

    }


}