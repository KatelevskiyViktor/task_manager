<?php

namespace app\models;

use app\Model;

class UloginModel extends Model
{
    const TABLE = 'wrks';
    public int $id;
    public string $fio;
    public string $nik;
    public string $password;
    public string $post;
    public string $lst_upd;
}