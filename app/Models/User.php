<?php

namespace App\Models;

use PHPFramework\Model;

class User extends Model
{
 
    protected string $table = 'users';
    
    protected array $loaded = ['login', 'email', 'password', 'pass-second'];
    protected array $fillable = ['login', 'email', 'password'];

    protected array $rules = [
        'required' => ['login', 'email', 'password', 'pass-second'],
        'email' => ['email'],
        'lengthMin' => [['password', 8]],
        'equals' =>  [['password', 'pass-second']],
        // 'unique' => [['email', 'users,email']],
    ];


}