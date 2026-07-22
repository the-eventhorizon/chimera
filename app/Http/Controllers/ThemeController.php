<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Template;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Theme;
use Illuminate\Support\Str;

class ThemeController extends Controller
{

    public function index()
    {
        $themes = Theme::all();
        return view('themes.index', [ 'themes' => $themes ]);
    }

    public function show(Theme $theme)
    {
        return view('themes.show', [ 'theme' => $theme ]);
    }

    public function create()
    {
        return view('themes.create');
    }
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'author' => 'required|string',
            'version' => 'required|string',
        ]);

        $theme = Theme::create(array_merge($attributes, ['slug' => Str::camel($attributes['name'])]));
        //create directory structure
        $themePath = resource_path('views/Frontend/themes/'.$theme->slug);
        File::ensureDirectoryExists($themePath);
        File::ensureDirectoryExists($themePath.'/components/layouts');
        File::ensureDirectoryExists($themePath.'/templates');
        File::copy(resource_path('views/Frontend/themes/default/components/layouts/app.blade.php'), $themePath.'/components/layouts/app.blade.php');

        foreach (File::files(resource_path('views/Frontend/themes/default/templates')) as $templateFile) {
            $filename = $templateFile->getFilename();
            File::copy($templateFile->getPathname(), $themePath.'/templates/'.$filename);

            Template::firstOrCreate(
                [
                    'theme_id' => $theme->id,
                    'file' => str_replace('.blade.php', '', $filename),
                ],
                [
                    'name' => Str::headline(str_replace('.blade.php', '', $filename)),
                ]
            );
        }

        return redirect()->route('themes.index')->with('success', 'Theme created successfully');
    }

    public function edit(Theme $theme)
    {
        return view('themes.edit', [ 'theme' => $theme ]);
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

        return redirect()->route('themes.show', ['theme' => $theme])->with('success', 'Theme updated successfully');
    }

    public function destroy(Theme $theme)
    {
        File::deleteDirectory(resource_path('views/Frontend/themes/'.$theme->slug));
        $theme->delete();
        return redirect()->route('themes.index')->with('success', 'Theme deleted successfully');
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
