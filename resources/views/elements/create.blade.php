<x-layouts.app>
    <x-slot:title>
        | Create
    </x-slot>
    <div class="grid gap-4">
        <div class="grid grid-cols-1">
            <div class="bg-chimera-200 border-2 border-chimera-100 rounded-lg p-4">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Create Element</h1>
                <p class="text-gray-700 dark:text-gray-300">Create a new element.</p>
                <form action="{{ route('elements.store', ['page' => $page]) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-4">
                        <div class="mb-4">
                            <label for="name" class="text-gray-700">Name</label>
                            <input type="text" name="name" id="name" class="w-full p-2 border-2 border-chimera-100 rounded-lg" required>
                        </div>
                        <div class="mb-4">
                            <label for="type" class="text-gray-700">Type</label>
                            <select name="type" id="type" class="w-full p-2 border-2 border-chimera-100 rounded-lg" required>
                                <option value="" selected disabled>Select a type</option>
                                <option value="wysiwyg">WYSIWYG</option>
                                <option value="plain-text">Plain Text</option>
                                <option value="heading">Heading</option>
                                <option value="image">Image</option>
                                <option value="list">List</option>
                                <option value="table">Table</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="content" class="text-gray-700">Content</label>
                            <textarea name="content" id="content" cols="30" rows="10" class="w-full p-2 border-2 border-chimera-100 rounded-lg">{{ old('content') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <x-buttons.chimera-dark-full type="submit">Create</x-buttons.chimera-dark-full>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
