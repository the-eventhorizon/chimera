<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Element;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ElementController extends Controller
{
    public function create(Page $page): View
    {
        return view('elements.create', ['page' => $page]);
    }

    public function edit(Page $page, Element $element): View
    {
        abort_unless($element->page_id === $page->id, 404);

        $content = $element->contents()->latest()->first();

        return view('elements.edit', [
            'page' => $page,
            'element' => $element,
            'content' => $content,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Page $page): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $element = Element::create([
            'name' => $attributes['name'],
            'type' => $attributes['type'],
            'page_id' => $page->id,
        ]);

        if (!empty($attributes['content'])) {
            $element->contents()->create([
                'content' => $attributes['content'],
            ]);
        }

        return redirect()->route('pages.show', $page)->with('success', 'Element created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page, Element $element): RedirectResponse
    {
        abort_unless($element->page_id === $page->id, 404);

        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $element->update([
            'name' => $attributes['name'],
            'type' => $attributes['type'],
        ]);

        if (array_key_exists('content', $attributes)) {
            $content = $element->contents()->latest()->first();

            if ($content) {
                $content->update(['content' => $attributes['content'] ?? '']);
            } elseif (!empty($attributes['content'])) {
                $element->contents()->create(['content' => $attributes['content']]);
            }
        }

        return redirect()->route('pages.show', $page)->with('success', 'Element updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page, Element $element): RedirectResponse
    {
        abort_unless($element->page_id === $page->id, 404);

        $element->delete();

        return redirect()->route('pages.show', $page)->with('success', 'Element deleted successfully.');
    }
}
