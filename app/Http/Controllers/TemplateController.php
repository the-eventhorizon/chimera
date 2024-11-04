<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    public function index()
    {
        return view('templates.index');
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string',
        ]);
        $template = Template::create([
            'name' => $attributes['name'],
            'file' => Str::slug($attributes['name']),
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

    public function destroy(Template $template)
    {
        $file = 'views/Frontend/templates/' . $template->file . '.blade.php';
        File::delete($file);
        $template->delete();
        return redirect()->route('templates.index')->with('success', 'Template deleted successfully');
    }
}
