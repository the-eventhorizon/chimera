<x-layouts.app>
    <x-slot:title>
        | Edit Element
    </x-slot>

    <form action="{{ route('elements.update', ['page' => $page, 'element' => $element]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" id="name" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old('name', $element->name) }}" required>
        </div>

        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
            <input type="text" name="type" id="type" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old('type', $element->type) }}" required>
        </div>

        <div class="mb-4">
            <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
            <textarea name="content" id="content" rows="8" class="form-textarea rounded-md shadow-sm mt-1 block w-full">{{ old('content', $content?->content) }}</textarea>
        </div>

        <x-buttons.chimera-light-outline type="submit">Update</x-buttons.chimera-light-outline>
    </form>
</x-layouts.app>

