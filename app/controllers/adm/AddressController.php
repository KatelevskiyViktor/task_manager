<?php

namespace app\controllers\adm;

use app\Controller;
use app\ErrorHandler;
use app\models\AdrsModel;

class AddressController extends Controller
{
    public function add(): void
    {
        $this->view->render(__DIR__ . '/../../../views/adm/add_address.php');
    }

    public function save(): void
    {
        $notification = [];
        $address = new AdrsModel();
        $address->title = clean($_POST['address']);

        if(!$address->title){
            $notification[] = error_msg('Поле: "Адрес" - обязательно к заполнению!');
            info($notification);
        }
        elseif (AdrsModel::find_by_some_column($address->title, 'title'))
        {
            $notification[] = error_msg('Такой адрес уже есть в базе. Адрес не должен повторяться.');
            info($notification);
        }
        else
        {
            $res = $address->insert();
            if($res) $notification[] = success_msg('Запись добавлена');
            else $notification[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        }
        info($notification);
    }

    public function view(): void
    {
        $adrs = AdrsModel::find_all(' order by id desc limit 5');
        $this->view->render(__DIR__ . '/../../../views/adm/view_addresses.php', compact('adrs'));
    }

    public function upd()
    {
        $notification = [];
        $address = new AdrsModel();
        $address->id = clean($_POST['id']);
        $address->title = clean($_POST['address']);

        if(!$address->title){
            $notification[] = error_msg('Поле: "Адрес" - пустое! Изменения не внесены.');
            info($notification);
        }
        elseif (AdrsModel::find_by_some_column($address->title, 'title'))
        {
            $notification[] = error_msg('Такой адрес уже есть в базе. Добавлять не нужно.');
            info($notification);
        }
        else
        {
            $res = (new AdrsModel())->upd_flx(['id' => $address->id, 'lst_upd' => date("Y-m-d H:i:s"),
                'title' => $address->title], 'adrs');
            if($res) $notification[] = success_msg('Запись обновлена!');
            else $notification[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
            info($notification);
        }
    }

    public function delete(): void
    {
        $notification = [];
        $id = clean($_POST['id']);
        $res = (new AdrsModel())->delete($id, 'adrs');
        if ($res) $notification[] = success_msg('Адрес удалён!');
        else $notification[] = error_msg('Что-то пошло не так. Попробуйте ещё раз');
        info($notification);
    }

    public function more_adr(): void
    {
        if (isset($_POST['start_from'])){
            $start_from = clean($_POST['start_from']);
            $adr = AdrsModel::find_all(" order by id desc limit {$start_from}, 5");
            echo json_encode($adr);
        } else {
            ErrorHandler::notification('Location: /adm/main', 'Понюхай енотовую жопу, снова фетишист =)', 'err');
        }
    }

}