<?php

namespace PHPFramework\Middleware;

class Admin
{

    public function handle(): void
    {
        if(!check_admin()) {
            session()->setFlash('error', 'Только для адмнистраторов');
            response()->redirect(base_url('/index'));
        }
    }

    
}