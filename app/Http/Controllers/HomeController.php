<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function dashboard(): View
    {
        return view('dashboard');
    }

    public function newElement(): View
    {
        if (request()->ajax()) {
            $elementCount = request('elementCount');
            return view('components.new-element', compact('elementCount'));
        }
        abort(403);
    }

    public function media(): View
    {
        return view('home');
    }

    public function logs(): View
    {
        return view('home');
    }

    public function activity(): View
    {
        return view('home');
    }

    public function reports(): View
    {
        return view('home');
    }

    public function help(): View
    {
        return view('home');
    }
}
