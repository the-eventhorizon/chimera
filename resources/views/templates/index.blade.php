<x-layouts.app>
    <x-slot:title>
        | Templates
    </x-slot>
    <ul class="space-y-2 font-medium">
        @foreach($templates as $template)
            <x-template-item :template="$template"></x-template-item>
        @endforeach
    </ul>
    <div class="mt-4">
        <x-links.edit href="{{ route('templates.create') }}">Create Template</x-links.edit>
    </div>
</x-layouts.app>
