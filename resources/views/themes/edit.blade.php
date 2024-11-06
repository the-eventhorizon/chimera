<x-layouts.app>
    <x-slot:title>
        | Edit Theme
    </x-slot>
    <form action="{{ route('themes.update', $theme) }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" name="name" id="name" class="form-input rounded-md shadow-sm mt-1 block w-full"
                   value="{{ old('name') ?? $theme->name }}" placeholder="e.g. Awesome Theme"/>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" class="form-textarea rounded-md shadow-sm mt-1 block w-full"
                      rows="3" placeholder="A short description of your Theme...">{{ old('description') ?? $theme->description }}</textarea>
        </div>
        <div class="mb-4">
            <label for="author" class="block text-sm font-medium text-gray-700">Author</label>
            <input type="text" name="author" id="author" class="form-input rounded-md shadow-sm mt-1 block w-full"
                   value="{{ old('author') ?? $theme->author }}" placeholder="e.g. {{ Auth::user()->username }}"/>
        </div>
        <div class="mb-4">
            <label for="version" class="block text-sm font-medium text-gray-700">Version</label>
            <input type="text" name="version" id="version" class="form-input rounded-md shadow-sm mt-1 block w-full"
                   value="{{ old('version') ?? $theme->version }}" placeholder="e.g. 1.0.0"/>
        </div>
        <div class="mb-4">
            <x-buttons.redshift-light-outline type="submit">Update</x-buttons.redshift-light-outline>
        </div>
    </form>
</x-layouts.app>
