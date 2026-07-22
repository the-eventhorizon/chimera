<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Theme;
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

        $template = $page->template;

        if (!$template) {
            abort(500);
        }

        $themeSlug = $theme?->slug ?? 'default';
        $viewName = 'Frontend.themes.'.$themeSlug.'.templates.'.$template->file;

        if (!view()->exists($viewName)) {
            $viewName = 'Frontend.templates.'.$template->file;
        }

        return view($viewName, compact('page'));
    }
}
