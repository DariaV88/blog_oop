<?php

namespace App\Models;

use PHPFramework\Model;

class Post extends Model
{
 
    protected string $table = 'posts';
    
    protected array $loaded = ['title', 'content', 'status', 'category_id', 'user_id', 'img'];
    protected array $fillable = ['title', 'content', 'status', 'category_id', 'user_id', 'img'];

    protected array $rules = [
        'required' => ['title', 'content',]
    ];

}