<?php
function clean(string $value = ""): string
{
    $value = trim($value);
    $value = stripslashes($value);
    $value = strip_tags($value);
    $value = htmlspecialchars($value);

    return $value;
}

function clean_arr(array $items): array
{
    foreach ($items as $index => $item) {
        $items[$index] = clean($item);
    }
    return $items;
}

function str_to_arr(string $str): array
{
    return explode(",", $str);
}

function arr_to_str(array $arr): string
{
    $str = '';
    $count = count($arr);
    foreach ($arr as $item) {
        if ($count > 1) $sp = ',';
        else $sp = '';
        $str .= $item . $sp;
        $count--;
    }

    return $str;
}

function arr_to_sql_str(array $arr, string $column): string
{
    $str = '';
    if(count($arr) == 1) $str .= " and (" . $column . " like '%{$arr[0]}%') ";
    elseif (count($arr) > 1) {
        foreach ($arr as $item) {
            $str .= " and (" . $column . " like '%{$item}%') ";
        }
    }
    return $str;
}

function str_to_sql_str(string $str, string $column): string
{
    if(!empty($str)) {
        $arr_wrks = str_to_arr($str);
        $str = arr_to_sql_str($arr_wrks, $column);
    }

    return $str;
}

function splt(string $str): array
{
    $items_with_ids = [];
    $items = explode(',', $str);
    foreach ($items as $item) {
        $items_with_ids[] = explode(';', $item);
    }
    return $items_with_ids;
}

function concat(string $post) : string
{
    $dispute = '';
    foreach ($post as $key => $value) {
        if(($key = substr($key, 0,7)) == 'dispute'){
            $dispute .= $value . ' ';
        }
    }
    return $dispute;
}

function error_msg($str): string
{
    return '<div class="alert alert-danger alert-dismissible fade show" role="alert">'.$str
        .'<div class="cross_close"><i class="fas fa-times"></i></div></div>';
}
function success_msg($str): string
{
    return '<div class="alert alert-success alert-dismissible fade show" role="alert">'.$str.
        '<div class="cross_close"><i class="fas fa-times"></i></div></div>';
}

function info($data): void
{
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

function is_dir_empty($dir) {
    $handle = opendir($dir);
    while (false !== ($entry = readdir($handle))) {
        if ($entry != "." && $entry != "..") {
            closedir($handle);
            return false;
        }
    }
    closedir($handle);
    return true;
}