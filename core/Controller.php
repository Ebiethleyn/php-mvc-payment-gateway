<?php

class Controller
{
    // Fungsi pembantu untuk memanggil tampilan (View) dan melempar data ke dalamnya
    public function view($view, $data = [])
    {
        require_once '../app/views/' . $view . '.php';
    }

    // Fungsi pembantu untuk memanggil model data (Model)
    public function model($model)
    {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }
}
