<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use PHPFramework\Pagination;

class HomeController 
{

    public function index() 
    {

       $posts_count = db()->query("select count(*) from posts")->getColumn();
       $pagination = new Pagination($posts_count);
       $limit = PAGINATION_SETTINGS['perPage'];

        $posts = db()->query("select posts.*, users.login AS username FROM posts JOIN users ON posts.user_id = users.id limit $limit offset {$pagination->getOffset()}")->get();

        return view('index', ['title' => 'Главная', 'posts' => $posts, 'pagination' => $pagination]);
    }

    public function single() 
    {
        $categories = db()->query("select * from categories")->get();

        $id = (int) request()->get('id');
        $post = db()->findOne("posts", $id);

        $user_id = $post['user_id'];
        $user = db()->findOne("users", $user_id);

        return view('single', ['title' => 'Пост', 'post' => $post, 'categories' => $categories, 'user' => $user]);
    }

        public function category() 
    {
        $id = (int) request()->get('id');
        $category = db()->findOne("categories", $id);

        $posts_count = db()->query("select count(*) from posts where category_id=$id")->getColumn();
        $pagination = new Pagination($posts_count);
        $limit = PAGINATION_SETTINGS['perPage'];

        $posts = db()->query("select posts.*, users.login AS username FROM posts JOIN users ON posts.user_id = users.id where category_id=$id limit $limit offset {$pagination->getOffset()}")->get();
        return view('category', ['title' => 'Категории', 'posts' => $posts, 'pagination' => $pagination, 'category' => $category]);
    }

    public function search() 
    {
        
        $text = trim(strip_tags(stripcslashes(htmlspecialchars($_POST['search']))));

        $posts_count = db()->query("select p.*, u.login from posts as p join users as u on p.user_id = u.id 
        where p.title like '%$text%' or p.content like '%$text%'")->getColumn();
        $pagination = new Pagination($posts_count);
        $limit = PAGINATION_SETTINGS['perPage'];

        $posts = db()->query("select p.*, u.login as username from posts as p join users as u on p.user_id = u.id 
        where p.title like '%$text%' or p.content like '%$text%' limit $limit offset {$pagination->getOffset()}")->get();

        if(!$posts) {
            return view('undefined');
        }

        return view('index', ['title' => 'Поиск', 'posts' => $posts, 'pagination' => $pagination, 'text' => $text,]);
}
}