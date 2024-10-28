<x-layouts.app>
    <x-slot:title>
        | Create Page
    </x-slot>
    <form action="{{ route('pages.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" name="title" id="title" class="form-input rounded-md shadow-sm mt-1 block w-full"
                   value="{{ old('title') }}"/>
            @error('title')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="parent" class="block text-sm font-medium text-gray-700">Parent page</label>
            <select name="parent" id="parent" class="form-select rounded-md shadow-sm mt-1 block w-full">
                <option value="">root</option>
                @php
                    function renderPageOptions($parents, $prefix = ''): void {
                        foreach ($parents as $page) {
                            echo "<option value=\"{$page->id}\">{$prefix} {$page->title}</option>";
                            if ($page->children) {
                            renderPageOptions($page->children, $prefix . '--');
                        }
                    }
                }
                @endphp
                @php renderPageOptions($parents) @endphp
            </select>
        </div>
        <div class="mb-4">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Create</button>
        </div>
    </form>
</x-layouts.app>
