<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function show(): View
    {
        $page = Page::where('slug', basename(request()->path()))->first();
        if (!$page->template) {
            abort(500);
        }
        return view('templates.'.$page->template->name, compact('page'));
    }
}
