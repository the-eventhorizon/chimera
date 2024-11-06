<x-layouts.app>
    <x-slot:title>
        | {{ $theme->name }}
    </x-slot>
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-redshift-500">{{ $theme->name }}</h1>
        <div class="flex space-x-2">
            <x-links.edit href="{{ route('themes.edit', $theme) }}">Edit</x-links.edit>
            <form action="{{ route('themes.destroy', $theme) }}" method="POST">
                @csrf
                @method('DELETE')
                <x-buttons.redshift-full type="submit">Delete</x-buttons.redshift-full>
            </form>
        </div>
    </div>
    <p class="text-redshift-200">{{ $theme->description }}</p>
    <div class="mt-4">
        <h2 class="text-lg font-bold text-redshift-500">Author</h2>
        <p class="text-redshift-200">{{ $theme->author }}</p>
    </div>
    <div class="mt-4">
        <h2 class="text-lg font-bold text-redshift-500">Version</h2>
        <p class="text-redshift-200">{{ $theme->version }}</p>
    </div>
    <div class="mt-4 flex space-x-2">
        <x-links.edit href="{{ route('themes.index') }}">Back</x-links.edit>
        <form action="{{ route('themes.activate', ['theme' => $theme]) }}" method="POST">
            @csrf
            @method('PATCH')
            <x-buttons.redshift-light-outline type="submit" :disabled="$theme->isActive()">
                <x-svgs.outline.general.check class="w-4 h-4 mr-1"/>
                {{ $theme->isActive() ? 'Activated' : 'Activate' }}
            </x-buttons.redshift-light-outline>
        </form>
    </div>
</x-layouts.app>
