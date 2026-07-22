<x-layouts.app>
    <x-slot:title>
        | Edit Template
    </x-slot>

    <form action="{{ route('templates.update', $template) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" id="name" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old('name', $template->name) }}" required>
        </div>

        <x-buttons.chimera-light-outline type="submit">Update</x-buttons.chimera-light-outline>
    </form>
</x-layouts.app>

