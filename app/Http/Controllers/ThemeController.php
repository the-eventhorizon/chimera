<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Theme;

class ThemeController extends Controller
{
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'author' => 'required|string',
            'version' => 'required|string',
        ]);

        $theme = Theme::create($attributes);
        //create directory structure
        $themePath = resource_path('views/Frontend/themes/'.$theme->name);
        File::ensureDirectoryExists($themePath);
        File::ensureDirectoryExists($themePath.'components/layouts');
        File::ensureDirectoryExists($themePath.'/templates');
        File::copy(resource_path('views/Frontend/themes/default/components/layouts/app.blade.php'), $themePath.'/components/layouts/app.blade.php');

        return redirect()->route('themes.index')->with('success', 'Theme created successfully');
    }

    public function update (Request $request, Theme $theme)
    {
        $attributes = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'author' => 'required|string',
            'version' => 'required|string',
        ]);

        $theme->update($attributes);

        return redirect()->route('themes.index')->with('success', 'Theme updated successfully');
    }

    public function activate(Theme $theme)
    {
        $activeTheme = Theme::where('active', true)->first();
        $activeTheme?->update(['active' => false]);
        $theme->update(['active' => true]);
        $newTemplate = $theme->templates()->first();

        $pages = Page::all();
        foreach ($pages as $page) {
            if ($newTemplate) {
                $page->template()->associate($newTemplate);
            } else {
                $page->template()->dissociate();
            }
            $page->save();
        }

        return redirect()->route('themes.index')->with([
            'success' => 'Theme activated successfully',
            'warning' => "All pages now use ".$theme->name."'s default template. You may need to update the layout of each page."
        ]);
    }
}
