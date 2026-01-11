<?php

namespace App\Models;

use PHPFramework\Model;

class Category extends Model
{
 
    protected string $table = 'categories';
    
    protected array $fillable = ['title'];
    protected array $loaded = ['title'];

    protected array $rules = [
        'required' => ['title'],
    ];

}