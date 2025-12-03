<?php

namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \App\Core\Auth::check();
        
        $data = [
            'user' => $user,
            'title' => 'Dashboard'
        ];
        
        $this->view('dashboard/index', $data);
    }
}