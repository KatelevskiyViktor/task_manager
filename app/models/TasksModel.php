<?php

namespace app\models;

use app\Model;

class TasksModel extends Model
{
    const TABLE = 'tasks';
    public string $title;
    public string $description;
    public string $workers;
    public string $adrs;
    public string $date_execution;
    public string|null $imgs;
}