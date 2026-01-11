<?php

namespace App\Controllers;

use App\Models\User;
use PHPFramework\Pagination;
use PHPFramework\Auth;

class UserController 
{

    public function register() 
    {
        return view('user/register', ['title' => 'Регистрация']);
    }


        public function login() 
    {
        return view('user/login', ['title' => 'Логин']);

    }

        public function auth()
    {
        $model = new User();
        $model->loadData();

        if (!$model->validate($model->attributes, [
            'required' => ['email', 'password'],
        ])) {
            echo json_encode(['status' => 'error', 'data' => $model->listErrors()]);
            die;
        }

        if (Auth::login([
            'email' => $model->attributes['email'],
            'password' => $model->attributes['password'],
        ])) {
            response()->redirect('/');
        } else {
            echo json_encode(['status' => 'error', 'data' => 'Неправильный email или пароль.']);
            response()->redirect('/login');
            // доделать
        }
        die;
    }

    public function logout()
    {
        Auth::logout();
        response()->redirect('/login');
    }

        public function index() 
    {
        $users_count = db()->query("select count(*) from users")->getColumn();
        $pagination = new Pagination($users_count);
        $limit = PAGINATION_SETTINGS['perPage'];

        $users = db()->query("select * from users limit $limit offset {$pagination->getOffset()}")->get();
        return view('admin/users/index', ['title' => 'Пользователи', 'users' => $users, 'pagination' => $pagination], 'layouts/default');
    }
    
        public function edit() 
    {
        $id = (int) request()->get('id');
        $user = db()->findOne("users", $id);
        return view('admin/users/edit', ['title' => 'Изменение пользователя', 'user' => $user]);
    }

        public function update() 
    {
        
        $model = new User;
        $model->loadData();
             
            if ($id = $model->update()) {
                session()->setFlash('success', 'Данные пользователя обновлены.');
                response()->redirect('/');
            } else {
                session()->setFlash('error', 'Ошибка при изменении');
                response()->redirect('/admin/users/edit');
            }
        
    }

        public function destroy() 
    {
        $id = (int) request()->get('id');
        $user = db()->delete("users", $id);
        response()->redirect('/admin/users');
    }

        public function store() 
    {
        $model = new User;
        $model->loadData();
        if(!$model->validate()) {
            session()->setFlash('error', 'Ошибка валидации');
            session()->set('form_errors', $model->getErrors());
            session()->set('form_data', $model->attributes);
        } else {
            $model->attributes['password'] = password_hash($model->attributes['password'], PASSWORD_DEFAULT);
            if ($id = $model->save()) {
                session()->setFlash('success', 'Спасибо за регистрацию. Ващ ID: ' . $id);
            } else {
                session()->setFlash('error', 'Возникла ошибка при регистрации.');
            }
        }
        response()->redirect('/register');
    }

}
