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
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'string|nullable',
            'type' => 'string|nullable',
            'page_id' => 'required|exists:pages,id',
        ]);

        $element = Element::create($attributes);

        $page = Page::find($attributes['page_id']);
        $element->page()->associate($page);
        $element->save();

        return response()->json($element, 201);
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
