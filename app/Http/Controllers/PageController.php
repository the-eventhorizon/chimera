<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Element;
use App\Models\Page;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $parents = Page::whereNull('parent_id')->with('children')->get();
        return view('pages.index', ['parents' => $parents]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $parents = Page::whereNull('parent_id')->with('children')->get();
        $templates = Template::all();

        return view('pages.create', [
            'parents' => $parents,
            'templates' => $templates,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //dd($request->all());
        $attributes = $request->validate([
            'title' => 'required|string',
            'parent' => 'nullable|exists:pages,id',
            'template' => 'required',
            'name' => 'required_if:template,_new',
        ]);
        //dd($attributes);

        if ($attributes['template'] === '_new') {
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
        } else {
            $template = Template::find($attributes['template']);
        }
        //dd($template);
        $page = Page::create(
            [
                'title' => $attributes['title'],
            ]);
        $page->template()->associate($template);

        if ($request->has('parent')) {
            $parent = Page::find($attributes['parent']);
            $page->parent()->associate($parent);

        }
        $page->save();
        return redirect()->route('pages.index')->with('success', 'Page created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page): View
    {
        return view('pages.show', ['page' => $page]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page): View
    {
        $parents = Page::whereNull('parent_id')->with('children')->get();
        $templates = Template::all();

        return view('pages.edit', [
            'page' => $page,
            'templates' => $templates,
            'parents' => $parents,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page): RedirectResponse
    {

        $attributes = $request->validate([
            'title' => 'required|string',
            'parent' => 'nullable|exists:pages,id',
            'template' => 'required',
            'name' => 'required_if:template,_new',
            'elements' => 'nullable|array',
            'elements.*.name' => 'string|nullable',
            'elements.*.type' => 'string|nullable',
            'elements.*.content' => 'sometimes|required'
        ]);

        if ($attributes['template'] === '_new') {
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
        } else {
            $template = Template::findOrFail((int) $attributes['template']);
        }

        $page->update([
            'title' => $attributes['title'],
        ]);
        $page->template()->associate($template);
        if ($request->has('parent')) {
            $parent = Page::find($attributes['parent']);
            $page->parent()->associate($parent);
        } else {
            $page->parent()->dissociate();
        }
        $page->save();

        if ($request->has('elements')) {
            foreach ($attributes['elements'] as $newElement) {
                $element = Element::create([
                    'name' => $newElement['name'],
                    'type' => $newElement['type'],
                ]);
                $element->page()->associate($page);
                $element->save();
                $content = Content::create([
                    'content' => $newElement['content']
                ]);
                $content->element()->associate($element);
                $content->save();
            }
        }
        return redirect()->route('pages.index')->with('success', 'Page updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'Page deleted successfully');
    }
}
