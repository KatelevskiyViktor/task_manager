<?php

namespace app;


abstract class Model
{

    public int $id;
    public static function find_by_some_column($value, $name_column='id'){
        $sql = 'SELECT * FROM ' . static::TABLE . ' WHERE ' . $name_column . '=:column';
        return Db::getInstance()->query($sql, static::class, [':column' => $value]);
    }

    public static function find_all($tail='', $arr=[])
    {
        $sql = 'select * from ' . static::TABLE . $tail;
        return Db::getInstance()->query($sql,static::class, $arr);
    }


    public function insert(): bool
    {
        $fields = get_object_vars($this);
        $cols = [];
        $data = [];
        foreach ($fields as $name => $value){
            if('id' == $name) {
                continue;
            }
                $cols[] = $name;
                $data[':' . $name] = $value;
        }
        $sql = 'insert into ' . static::TABLE . ' (' . implode(',', $cols) . ') 
        values (' . implode(',', array_keys($data)) . ')';
        return Db::getInstance()->execute($sql, $data);
    }

    public function update(): bool
    {
        $fields = get_object_vars($this);
        $id = '';
        $valId = 0;
        $sql = 'update ' . static::TABLE . ' set ';
        $i = 1;
        foreach ($fields as $name => $value){
            if('id' == $name) {
                $id = $name;
                $valId = $value;
                if(!$valId){
                    $id = 'user_id';
                    $valId = $fields['user_id'];
                }
                continue;
            }
                $sql = $sql.$name. '=\''. $value.'\'';
                $i++;
                if( $i != count($fields)){
                    $sql = $sql.',';
                }
        }
        $sql = $sql.' where '. $id . '='.$valId;
        return Db::getInstance()->execute($sql);
    }

    public function upd_flx(array $colums, string $table): bool
    {
        $i = 1;
        $id = '';
        $val_id = 0;
        $sql = 'update ' . $table . ' set ';
        foreach($colums as $name => $value) {
            if($name == 'id') {
                $id = $name;
                $val_id = $value;
            } else {
                $sql = $sql.$name. '=\''. $value.'\'';
                $i++;
                if( $i != count($colums)){
                    $sql = $sql.',';
                }
            }
        }
        $sql = $sql.' where '. $id . '='.$val_id;
        return Db::getInstance()->execute($sql);
    }


    public function delete(int $id, string $table): bool
    {
        $sql = 'delete from ' . $table . ' where id=' . $id;
        return Db::getInstance()->execute($sql);
    }
}