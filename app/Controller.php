<?php

namespace app;
use app\models\TasksModel;

abstract class Controller
{
    protected $view;

    public function __construct()
    {
        $this->view = new View();

    }

    public function find_by_date(): void
    {
        if (isset($_POST['dates'])){
            $_SESSION['date_start'] = clean($_POST['dates'][0]);
            $_SESSION['date_end'] = clean($_POST['dates'][1]);
            $str_wrks = clean($_POST['str_wrks']);
            $str_adrs = clean($_POST['str_adrs']);
            $_SESSION['str_adrs'] = str_to_sql_str($str_adrs, 'adrs');
            $_SESSION['str_wrks'] = str_to_sql_str($str_wrks, 'workers');
            $tasks = TasksModel::find_all(" where (date_execution between '{$_SESSION['date_start']}' and '{$_SESSION['date_end']}') {$_SESSION['str_adrs']} {$_SESSION['str_wrks']} order by date_execution asc limit 10");
            echo json_encode($tasks);
        } else {
            ErrorHandler::notification('Location: /adm/main', 'Понюхай енотовую жопу =)', 'err');
        }

    }

    public function status_changer()
    {
        $id = (int)clean($_POST['id']);
        $status = (int)clean($_POST['status']);
        $res = (new TasksModel)->upd_flx(['id' => $id, 'status' => $status], 'tasks');
        if($res) $data[] = success_msg('Статус изменён');
        else $data[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($data);
    }

    public function more(): void
    {
        if (isset($_POST['start_from'])){
            $start_from = clean($_POST['start_from']);
            $str_adrs = $_SESSION['str_adrs'] ?? '';
            $str_wrks = $_SESSION['str_wrks'] ?? '';
            $tasks = TasksModel::find_all(" where (date_execution between '{$_SESSION['date_start']}' and '{$_SESSION['date_end']}') {$str_adrs} {$str_wrks} order by date_execution asc limit {$start_from}, 10");
            echo json_encode($tasks);
        } else {
            ErrorHandler::notification('Location: /adm/main', 'Понюхай енотовую жопу, снова фетишист =)', 'err');
        }
    }

    public function search(): void
    {
        if (isset($_POST['srch_data'])){
            $srch_data = clean($_POST['srch_data']);
            $tasks = TasksModel::find_all(" where title like '%{$srch_data}%' or workers like '%{$srch_data}%' or description like '%{$srch_data}%' or adrs like '%{$srch_data}%' or status like '%{$srch_data}%' order by date_execution asc limit 5");
            echo json_encode($tasks);
        } else {
            ErrorHandler::notification('Location: /adm/main', 'Ну ты и извращенец! =)', 'err');
        }

    }

    public function more_for_srch(): void
    {
        if (isset($_POST['srch_data']) && isset($_POST['start_from'])){
            $srch_data = clean($_POST['srch_data']);
            $start_from = clean($_POST['start_from']);
            $tasks = TasksModel::find_all(" where title like '%{$srch_data}%' or workers like '%{$srch_data}%' or description like '%{$srch_data}%' or adrs like '%{$srch_data}%' or status like '%{$srch_data}%' order by date_execution desc limit {$start_from}, 5");
            echo json_encode($tasks);
        } else {
            ErrorHandler::notification('Location: /adm/main', 'Не получится! =)', 'err');
        }

    }

    public function upd_imgs_task()
    {
        $del_img = clean($_POST['img_del']);
        $notification_data = static::$column == 'imgs' ? $this->del_file($del_img, true) : $this->del_file($del_img);
        $add_imgs = clean($_POST['imgs_add']);
        $id = clean($_POST['id']);
        $res = (new TasksModel())->upd_flx([static::$column => $add_imgs, 'lst_upd' => date("Y-m-d H:i:s"), 'id' => $id], 'tasks');
        if($res) $notification_data[] = success_msg(static::$notif);
        else $notification_data[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($notification_data);
    }

    public function add_file($file_name, $usr_path=''): array|null
    {

        $names = [];
        // Разрешенные расширения файлов.
        $allow = array();

        // Запрещенные расширения файлов.
        $deny = array(
            'phtml', 'php', 'php3', 'php4', 'php5', 'php6', 'php7', 'phps', 'cgi', 'pl', 'asp',
            'aspx', 'shtml', 'shtm', 'htaccess', 'htpasswd', 'ini', 'log', 'sh', 'js', 'html',
            'htm', 'css', 'sql', 'spl', 'scgi', 'fcgi', 'exe'
        );

        // Директория куда будут загружаться файлы.
        $folder = date('Y-m-d');
        $path = __DIR__ . "/../public/img/{$usr_path}{$folder}/";
        if(!file_exists($path)) mkdir($path);

        $data = array();

            // Преобразуем массив $_FILES в удобный вид для перебора в foreach.
            $files = array();
            $diff = count($file_name) - count($file_name, COUNT_RECURSIVE);
            if ($diff == 0) {
                $files = array($file_name);
            } else {
                foreach($file_name as $k => $l) {
                    foreach($l as $i => $v) {
                        $files[$i][$k] = $v;
                    }
                }
            }

            foreach ($files as $file) {
                $error = $success = '';
                $name = '';

                // Проверим на ошибки загрузки.
                if (!empty($file['error']) || empty($file['tmp_name'])) {
                    $error = 'Не удалось загрузить файл.';
                } elseif ($file['tmp_name'] == 'none' || !is_uploaded_file($file['tmp_name'])) {
                    $error = 'Не удалось загрузить файл.';
                } else {
                    // Оставляем в имени файла только буквы, цифры и некоторые символы.
                    $pattern = "[^a-zа-яё0-9,~!@#%^-_\$\?\(\)\{\}\[\]\.]";
                    $name = mb_eregi_replace($pattern, '-', $file['name']);
                    $name = mb_ereg_replace('[-]+', '-', $name);
                    $parts = pathinfo($name);


                    if (empty($name) || empty($parts['extension'])) {
                        $error = 'Недопустимый тип файла';
                    } elseif (!empty($allow) && !in_array(strtolower($parts['extension']), $allow)) {
                        $error = 'Недопустимый тип файла';
                    } elseif (!empty($deny) && in_array(strtolower($parts['extension']), $deny)) {
                        $error = 'Недопустимый тип файла';
                    } else {
                        // Перемещаем файл в директорию.
                        if (move_uploaded_file($file['tmp_name'], $path . $name)) {
                            // Далее можно сохранить название файла в БД и т.п.
                            $success = 'Файл «' . $name . '» успешно загружен.';
                        } else {
                            $error = 'Не удалось загрузить файл.';
                        }
                    }
                }

                if (!empty($success)) {
                    $data[] = success_msg($success);
                }
                if (!empty($error)) {
                    $data[] = error_msg($error);
                }
                $names[] = $folder.'/'.$name;
            }



// Вывод сообщений о результате загрузки.

        return [$names, $data];
    }

    public function del_file($del_img, $adm=false): array
    {
        $notification_data = [];
       if($adm) $path_imgs = __DIR__ . "/../public/img/";
       else $path_imgs = __DIR__ . "/../public/img/usr/";
            if(file_exists($path_imgs . $del_img)){
                if(unlink($path_imgs . $del_img))$notification_data[] = success_msg('Изображение '
                    . substr($del_img, 11, -1) . ' удалено!');

                $dir_img = substr($del_img, 0, 10);
                if (is_dir_empty($path_imgs . $dir_img)) {
                    if (rmdir($path_imgs . $dir_img)) $notification_data[] = success_msg('Директория "' .
                        $dir_img . '" удалена так как в ней больше нет изображений!');
                }
            } else{
                $notification_data[] = error_msg('Изображения с таким именем не существует.');
            }
        return $notification_data;
    }

}