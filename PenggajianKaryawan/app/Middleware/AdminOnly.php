<?php

namespace App\Middleware;

class AdminOnly
{
    public static function handle()
    {
        $user = \App\Core\Auth::user();
        
        if (!$user || $user['role'] !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            echo "Akses ditolak. Hanya admin yang dapat mengakses halaman ini.";
            exit();
        }
    }
}