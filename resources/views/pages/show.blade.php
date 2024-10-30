<x-layouts.app>
    <x-slot:title>
        | {{ $page->title }}
    </x-slot>
    <x-links.edit href="{{ route('pages.edit', ['page' => $page]) }}">Edit</x-links.edit>
</x-layouts.app>
