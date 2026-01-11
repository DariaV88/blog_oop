<?php

namespace PHPFramework;

use Valitron\Validator;

class Model 
{
    protected array $fillable = [];
    public array $attributes = [];
    protected array $rules = [];
    protected array $errors = [];
    protected string $table;
    public bool $timestamps = true;

        public function save($file_url = false): false|string
    {
        foreach ($this->attributes as $k => $v) {
            if (!in_array($k, $this->fillable)) {
                unset($this->attributes[$k]);
            }
        }

        if ($file_url) {
            $this->attributes['img'] = $file_url;
        }


        $fields_keys = array_keys($this->attributes);
        $fields = array_map(fn($field) => "`{$field}`", $fields_keys);
        $fields = implode(',', $fields);

        $placeholders = array_map(fn($field) => ":{$field}", $fields_keys);
        $placeholders = implode(',', $placeholders);

        $query = "insert into {$this->table} ($fields) values ($placeholders)";
        db()->query($query, $this->attributes);
        return db()->getInsertId();
    }

    public function update(): false|string
{

     $attributes = request()->getData();

     unset($attributes['csrf_token']);
     
    $fields_keys = array_keys($attributes);
    $set_parts = array_map(fn($field) => "`{$field}` = :{$field}", $fields_keys);
    $set_clause = implode(', ', $set_parts);

    $params = $attributes;

    $params['id'] = $attributes['id'];

    

    $query = "UPDATE {$this->table} SET {$set_clause} WHERE `id` = :id";
   

    db()->query($query, $params);

    return true;
}

     public function loadData(): void
    {

       
        $data = request()->getData();
        
        foreach ($this->loaded as $field) {
            if (isset($data[$field])) {
                $this->attributes[$field] = $data[$field];
            } else {
                $this->attributes[$field] = '';
            }
        }


    }

    public function validate(array $data = [], array $rules = []): bool
    {

        if(!$data) {
            $data = $this->attributes;
        }
          if(!$rules) {
            $rules = $this->rules;
        }



        // Validator::addRule('unique', function ($field, $value, array $params, array $fields) {
        //     var_dump($value);
        //     die;
        // $data = explode(',', $params[0]);
        // return !(db()->findOne($data[0], $value, $data[1]));
        // }, 'Почта должна быть уникальной');

        Validator::langDir(WWW . '/lang');
        Validator::lang('ru');
        $validator = new Validator($data);
        $validator->rules($rules);
        if($validator->validate()) {
            return true;
        } else {
            $this->errors = $validator->errors();
            return false;
        }

    }

    public function getErrors(): array 
    {
        return $this->errors;
    }

}
