<?php

namespace App\Controllers;

use App\Models\User;
use PHPFramework\Pagination;

class AdminController 
{

    public function index() 
    {
        $users_count = db()->query("select count(*) from users")->getColumn();
        $pagination = new Pagination($users_count);
        $limit = PAGINATION_SETTINGS['perPage'];

        $users = db()->query("select * from users limit $limit offset {$pagination->getOffset()}")->get();
        return view('admin/users/index', ['title' => 'Пользователи', 'users' => $users, 'pagination' => $pagination]);
    }

    
    public function pro() 
    {
        return view('admin/register');
    }

        public function store() 
    {
            if ($id = $model->save()) {
                session()->setFlash('success', 'Спасибо за регистрацию. Ваш ID: ' . $id);
            } else {
                session()->setFlash('error', 'Возникла ошибка при регистрации.');
            }
        
    }

}
