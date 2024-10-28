<?php

namespace App\Http\Controllers;

use App\Models\Element;
use App\Models\Page;
use Illuminate\Http\Request;

class ElementController extends Controller
{
    public function create(Page $page)
    {
        return view('elements.create', ['page' => $page]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Page $page)
    {
        $attributes = $request->validate([
            'name' => 'required|string',
            'type' => 'required|string'
        ]);

        $element = Element::create($attributes);

        $element->page()->associate($page);
        $element->save();

        return redirect()->route('pages.show', ['page' => $page->slug]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Element $element)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Element $element)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Element $element)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Element $element)
    {
        //
    }
}
