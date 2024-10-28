<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parents = Page::whereNull('parent_id')->with('children')->get();
        return view('pages.index', ['parents' => $parents]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pages = Page::all();
        return view('pages.create', ['pages' => $pages]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => 'required|string',
            'parent' => 'nullable|exists:pages,id'
        ]);
        //dd($attributes);
        $page = Page::create(
            [
            'title' => $attributes['title'],
            'slug' => Str::replace(' ', '-', Str::lower($attributes['title']))
            ]);

        if ($request->has('parent')) {
            $parent = Page::find($attributes['parent']);
            $page->parent()->associate($parent);
            $page->save();
        }

        return redirect()->route('pages.index')->with('success', 'Page created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        return view('pages.show', ['page' => $page]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        return view('pages.edit', ['page' => $page]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        //
    }
}
