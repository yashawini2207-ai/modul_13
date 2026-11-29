<?php

namespace App\Http\Controllers;

// Dibuat oleh: yashawini
class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';

        return view('home', ['pageTitle' => $pageTitle]);
    }
}   
