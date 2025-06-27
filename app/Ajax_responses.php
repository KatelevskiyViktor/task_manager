<?php


class Ajax_responses
{
    public static function for_my_thoughts($res)
    {
        if($res) echo 'Ага, запись добавлена =).msg';
        else echo 'Что-то пошло не так. Попробуйте ещё раз =).msg';
    }

    public static function for_blmail_index($res)
    {
        if($res) echo 'Ага, запись добавлена =).msg';
        else echo 'Что-то пошло не так. Попробуйте ещё раз =).msg';
    }
    public static function for_blmail_index_sec()
    {
        echo 'Что-то пошло не так =(.msg';
    }
}