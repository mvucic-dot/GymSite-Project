<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function programs()
    {
        return view('programs');
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function trainers()
    {
        return view('trainers');
    }

    public function contact()
    {
        return view('contact');
    }
}
