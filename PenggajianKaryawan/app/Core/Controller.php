<?php

namespace App\Core;

class Controller
{
    protected $model;

    public function view($view, $data = [])
    {
        $viewPath = __DIR__ . '/../../resources/views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            extract($data);
            require_once $viewPath;
        } else {
            throw new \Exception("View {$viewPath} tidak ditemukan");
        }
    }

    public function model($model)
    {
        $modelPath = "App\\Models\\{$model}";
        $this->model = new $modelPath();
        return $this->model;
    }
}