<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function show(): View
    {
        $theme = Theme::where('active', 1)->first();
        $page = Page::where('slug', basename(request()->path()))->first();
        if (!$page) {
            abort(404);
        }
        $template = $page->template()->where('theme_id', $theme->id)->first();
        if (!$template) {
            abort(500);
        }
        return view('Frontend.templates.themes.'.$theme->name.'.'.$template->name, compact('page'));
    }
}
