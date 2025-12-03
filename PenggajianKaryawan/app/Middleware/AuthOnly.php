<?php

namespace App\Middleware;

class AuthOnly
{
    public static function handle()
    {
        $user = \App\Core\Auth::user();
        
        if (!$user) {
            header('Location: /login');
            exit();
        }
    }
}