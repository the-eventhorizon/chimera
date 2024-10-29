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
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'content' => 'required|string',
            'element_id' => 'required|exists:elements,id'
        ]);

        $content = Content::create($attributes);

        $element = Element::find($attributes['element_id']);
        $content->element()->associate($element);
        $content->save();

        return response()->json($content, 201);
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
