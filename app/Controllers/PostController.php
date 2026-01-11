<?php

namespace App\Controllers;

use App\Models\Post;

use PHPFramework\Pagination;
use PHPFramework\File;

class PostController 
{

    public function index() 
    {
        $posts_count = db()->query("select count(*) from posts")->getColumn();
        $pagination = new Pagination($posts_count);
        $limit = PAGINATION_SETTINGS['perPage'];

    $categories = db()->query("select * from categories")->get();

    $categoriesMap = [];
    foreach ($categories as $category) {
        $categoriesMap[$category['id']] = $category['title'];
    }

    $users = db()->query("select * from users")->get();

    $usersMap = [];
    foreach ($users as $user) {
        $usersMap[$user['id']] = $user['login'];
    }

        $posts = db()->query("select * from posts limit $limit offset {$pagination->getOffset()}")->get();
        return view('admin/posts/index', ['title' => 'Посты', 'posts' => $posts, 'pagination' => $pagination, 
        'categoriesMap' => $categoriesMap, 'usersMap' => $usersMap]);
    }

        public function create() 
    {
        $categories = db()->findAll("categories");
        return view('admin/posts/create', ['title' => 'Создание поста', 'categories' => $categories]);
    }

    
        public function store() 
    {

        $file = new File('img');
        $file_url = $file->save();

        $model = new Post;
        $model->loadData();

        if(!$model->validate()) {
            session()->setFlash('error', 'Ошибка валидации');
            session()->set('form_errors', $model->getErrors());
            session()->set('form_data', $model->attributes);
        } else {
            if ($id = $model->save($file_url)) {
                session()->setFlash('success', 'Пост создан.');
            } else {
                session()->setFlash('error', 'Ошибка');
            }
        }
        response()->redirect('/admin/posts');

    }

        public function edit() 
    {
        $id = (int) request()->get('id');
        $post = db()->findOne("posts", $id);
        $categories = db()->findAll("categories");
        return view('admin/posts/edit', ['title' => 'Пост', 'post' => $post, 'categories' => $categories]);
    }

        public function update() 
    {
        $model = new Post;
        $model->loadData();
             
            if ($id = $model->update()) {
                session()->setFlash('success', 'Пост обновлен.');
            } else {
                session()->setFlash('error', 'Ошибка обновления.');
            }
        response()->redirect('/admin/posts');
    }


        public function destroy() 
    {
        $id = (int) request()->get('id');
        $post = db()->delete("posts", $id);
        response()->redirect('/admin/posts');
    }

}
