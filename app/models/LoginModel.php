<?php

namespace app\models;

use app\Model;

class LoginModel extends Model
{
    const TABLE = 'adm';

    public int $id;
    public string $email;
    public string $pass;
    public string $lst_upd;

}