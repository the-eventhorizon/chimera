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
        if ($page->theme) {
            return view('Frontend.themes.'.$page->theme->name.'.'.$page->template->name, compact('page'));
        }
        return view('Frontend.templates.themes.default'.$page->template->name, compact('page'));
    }
}
