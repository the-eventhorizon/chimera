<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TemplateController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string',
            'file' => 'required|string',
        ]);

        $template = Template::create($attributes);
        return response()->json($template, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Template $template)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Template $template)
    {
        $file = $template->file . 'blade.php';
        //delete file
        File::delete(resource_path('views/templates/' . $file));
        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template deleted successfully');

    }
}
