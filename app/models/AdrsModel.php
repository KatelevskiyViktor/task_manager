<?php

namespace app\models;

use app\Model;

class AdrsModel extends Model
{
    const TABLE = 'adrs';
    public int $id;
    public string $title;
}