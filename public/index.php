<?php

if(PHP_MAJOR_VERSION < 8){
    die('Необходима версия php >= 8');
}

require_once __DIR__.'/../app/init.php';
require_once __DIR__.'/../app/function.php';

new \app\App();









