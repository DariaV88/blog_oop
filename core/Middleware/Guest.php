<?php

namespace PHPFramework\Middleware;

class Guest
{

    public function handle(): void
    {
        if(check_auth()) {
            session()->setFlash('error', 'Пользователь уже вошёл в аккаунт');
            response()->redirect(base_url('/index'));
        }
    }

    
}