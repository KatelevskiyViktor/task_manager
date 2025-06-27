<?php

namespace app\models;

use app\Model;

class WrksModel extends Model
{
    const TABLE = 'wrks';
    public string $fio;
    public string $nik;
    public string $password;
    public string $post;
}