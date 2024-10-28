<x-layouts.app>
    <x-slot:title>
        | {{ $page->title }}
    </x-slot>
    <a href="{{ route('pages.edit', ['page' => $page]) }}">Edit</a>
</x-layouts.app>
