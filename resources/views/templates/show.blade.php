<x-layouts.app>
    <x-slot:title>
        | {{ $template->name }}
    </x-slot>

    <div class="space-y-3">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $template->name }}</h1>
        <p class="text-gray-700 dark:text-gray-300">File: {{ $template->file }}.blade.php</p>

        <div class="flex gap-2">
            <x-links.edit href="{{ route('templates.edit', $template) }}">Edit</x-links.edit>
            <x-links.edit href="{{ route('templates.index') }}">Back</x-links.edit>
        </div>
    </div>
</x-layouts.app>

