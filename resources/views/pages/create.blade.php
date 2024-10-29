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
            <label for="template" class="block text-sm font-medium text-redshift-200">Template</label>
            <select name="template" id="template" class="form-select rounded-md shadow-sm mt-1 block w-full">
                <option value="">Select a template</option>
                <option value="_new">New Template</option>
                @foreach($templates as $template)
                    <option value="{{ $template->id }}">{{ $template->name }}</option>
                @endforeach
            </select>
        </div>
        <div id="new-template" class="hidden">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-redshift-200">Name</label>
                <input type="text" name="name" id="name" class="form-input rounded-md shadow-sm mt-1 block w-full"
                       value="{{ old('name') }}" disabled="disabled"/>
            </div>
        </div>
        <div class="mb-4">
            <x-buttons.redshift-light-outline type="submit">Create</x-buttons.redshift-light-outline>
        </div>
    </form>

    <script>
        const newTemplate = document.getElementById('new-template');
        const name = document.getElementById('name');

        document.getElementById('template').addEventListener('change', () => {
            if (document.getElementById('template').value === '_new') {
                newTemplate.classList.remove('hidden');
                name.removeAttribute('disabled');
            } else {
                newTemplate.classList.add('hidden');
                name.setAttribute('disabled', 'disabled');
            }
        });
    </script>
</x-layouts.app>
