<?php

namespace App\Controllers;

use App\Models\Category;
use PHPFramework\Pagination;

class CategoryController 
{

    public function index() 
    {
        $categories_count = db()->query("select count(*) from categories")->getColumn();
        $pagination = new Pagination($categories_count);
        $limit = PAGINATION_SETTINGS['perPage'];

        $categories = db()->query("select * from categories limit $limit offset {$pagination->getOffset()}")->get();
        return view('admin/categories/index', ['title' => 'Категории', 'categories' => $categories, 'pagination' => $pagination]);
    }


        public function create() 
    {
        return view('admin/categories/create', ['title' => 'Создание категории']);
    }

        public function store() 
    {
        $model = new Category;
        $model->loadData();
        if(!$model->validate()) {
            session()->setFlash('error', 'Ошибка валидации');
            session()->set('form_errors', $model->getErrors());
            session()->set('form_data', $model->attributes);
        } else {
            if ($id = $model->save()) {
                session()->setFlash('success', 'Категория создана. ID: ' . $id);
            } else {
                session()->setFlash('error', 'Возникла ошибка.');
            }
        }
        response()->redirect('/admin/categories');
    }


        public function edit() 
    {
        $id = (int) request()->get('id');
        $category = db()->findOne("categories", $id);
        return view('admin/categories/edit', ['title' => 'Категория', 'category' => $category]);
    }

        public function update() 
    {
        $model = new Category;
        $model->loadData();
             
            if ($id = $model->update()) {
                session()->setFlash('success', 'Категория обновлена.');
            } else {
                session()->setFlash('error', 'Ошибка обновления.');
            }
        response()->redirect('/admin/categories');
    }


        public function destroy() 
    {
        $id = (int) request()->get('id');
        $category = db()->delete("categories", $id);
        response()->redirect('/admin/categories');
    }

}
