<x-layouts.app>
    <x-slot:title>
        | Themes
    </x-slot>
    <ul class="space-y-2 font-medium">
        @foreach($themes as $theme)
            <x-theme-item :theme="$theme"/>
        @endforeach
    </ul>
    <div class="mt-4">
        <x-links.edit href="{{ route('themes.create') }}">New Theme</x-links.edit>
    </div>
</x-layouts.app>
