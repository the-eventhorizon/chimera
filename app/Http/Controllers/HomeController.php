<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function dashboard(): View
    {
        return view('dashboard');
    }
}
