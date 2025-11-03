<?php namespace App\Controllers;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        $data['title'] = 'Home';
        return view('home', $data);
    }

    public function about()
    {
        $data['title'] = 'About';
        return view('about', $data);
    }
}

