<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Element;
use Illuminate\Http\Request;

class ContentController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Element $element)
    {
        $attributes = $request->validate([
            'content' => 'required|string'
        ]);

        $content = Content::create($attributes);

        $content->element()->associate($element);
        $content->save();

        return redirect()->route('pages.show', ['page' => $element->page->slug]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Content $content)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Content $content)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Content $content)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Content $content)
    {
        //
    }
}
