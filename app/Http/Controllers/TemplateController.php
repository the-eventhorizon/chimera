<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        $templates = Template::query()->with('theme')->latest()->get();

        return view('templates.index', ['templates' => $templates]);
    }

    public function create(): View
    {
        return view('templates.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => 'required|string',
        ]);

        $activeTheme = Theme::getActiveTheme();

        $template = Template::create([
            'name' => $attributes['name'],
            'file' => Str::slug($attributes['name']),
            'theme_id' => $activeTheme?->id,
        ]);
        $fileContent = <<<HTML
            <div>
            <!--      Your content here      -->
            </div>

            HTML;
        File::ensureDirectoryExists(resource_path('views/Frontend/templates'));
        File::put(resource_path('views/Frontend/templates/' . $template->file . '.blade.php'), $fileContent);

        return redirect()->route('templates.index')->with('success', 'Template created successfully');
    }

    public function show(Template $template): View
    {
        return view('templates.show', ['template' => $template]);
    }

    public function edit(Template $template): View
    {
        return view('templates.edit', ['template' => $template]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => 'required|string',
        ]);

        $newFile = Str::slug($attributes['name']);
        $oldPath = resource_path('views/Frontend/templates/'.$template->file.'.blade.php');
        $newPath = resource_path('views/Frontend/templates/'.$newFile.'.blade.php');

        if ($template->file !== $newFile && File::exists($oldPath)) {
            File::move($oldPath, $newPath);
        }

        $template->update([
            'name' => $attributes['name'],
            'file' => $newFile,
        ]);

        return redirect()->route('templates.index')->with('success', 'Template updated successfully');
    }

    public function destroy(Template $template): RedirectResponse
    {
        $file = resource_path('views/Frontend/templates/' . $template->file . '.blade.php');
        File::delete($file);
        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template deleted successfully');
    }
}
