<x-layouts.app>
    <x-slot:title>
        | Edit Page
    </x-slot>
    <form action="{{ route('pages.update', ['page' => $page->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-redshift-200">Title</label>
            <input type="text" name="title" id="title" class="form-input rounded-md shadow-sm mt-1 block w-full"
                   value="{{ $page->title }}"/>
            @error('title')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="parent" class="block text-sm font-medium text-redshift-200">Parent page</label>
            <select name="parent" id="parent" class="form-select rounded-md shadow-sm mt-1 block w-full">
                <option value="">root</option>
                @php
                    function renderPageOptions($parents, $selected, $prefix = ''): void {
                        foreach ($parents as $page) {
                            echo "<option value=\"{$page->id}\" " . ($selected === $page->id ? 'selected' : '') . ">{$prefix} {$page->title}</option>";
                            if ($page->children) {
                            renderPageOptions($page->children, $selected, $prefix . '--');
                        }
                    }
                }
                @endphp
                @php renderPageOptions($parents, $page->parent) @endphp
            </select>
        </div>
        <div id="new-elements">

        </div>
        <div class="mb-4">
            <x-button-redshift-light-outline type="button" id="add-element-button">
                Add Element
            </x-button-redshift-light-outline>
        </div>
        <div class="mb-4">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Update</button>
        </div>
    </form>
    <script>
        const addElementButton = document.getElementById('add-element-button');
        const newElements = document.getElementById('new-elements');
        let elementCount = 0;
        addElementButton.addEventListener('click', () => {
            const newElement = document.createElement('div');
            newElement.id = `element-${elementCount}`;
            newElement.innerHTML = `
                <div class="mb-4">
                    <label for="elements-${elementCount}-name-" class="block text sm font-medium text-redshift-200">Name</label>
                    <input type="text" name="elements-name[${elementCount}]" id="elements-${elementCount}-name" class="form-input rounded-md shadow-sm mt-1 block w-full"/>
                </div>
                <div class="mb-4">
                    <label for="elements-${elementCount}-type" class="block text sm font-medium text-redshift-200">Type</label>
                    <select name="elements-type[${elementCount}]" id="elements-${elementCount}-type" class="form-select rounded-md shadow-sm mt-1 block w-full">
                        <option value="select">Select a type</option>
                        <option value="wysiwyg">WYSIWYG</option>
                        <option value="plain-text">Plain Text</option>
                        <option value="heading">Heading</option>
                        <option value="image">Image</option>
                        <option value="list">List</option>
                        <option value="table">Table</option>
                    </select>
                </div>
                <div class="mb-4 hidden disabled" id="elements-${elementCount}-type-wysiwyg" data-id="wysiwyg">
                    <label for="elements-${elementCount}-content" class="block text-sm font-medium text-redshift-200">Content</label>
                    <textarea name="elements-content[${elementCount}]" id="elements-${elementCount}-content" class="form-input rounded-md shadow-sm mt-1 block w-full"></textarea>
                </div>
                <div class="mb-4 hidden disabled" id="elements-${elementCount}-type-plain-text" data-id="plain-text">
                    <label for="elements[${elementCount}][content]" class="block text-sm font-medium text-redshift-200">Content</label>
                    <textarea name="elements-content[${elementCount}]" id="elements-${elementCount}-content" class="form-input rounded-md shadow-sm mt-1 block w-full"></textarea>
                </div>
                <div class="mb-4 hidden disabled" id="elements-${elementCount}-type-heading" data-id="heading">
                    <label for="elements[${elementCount}][content]" class="block text-sm font-medium text-redshift-200">Content</label>
                    <input type="text" name="elements-content[${elementCount}]" id="elements-${elementCount}-content" class="form-input rounded-md shadow-sm mt-1 block w-full"/>
                </div>
                <div class="mb-4 hidden disabled" id="elements-${elementCount}-type-image" data-id="image">
                    <label for="elements[${elementCount}][content]" class="block text-sm font-medium text-redshift-200">Content</label>
                    <input type="file" name="elements-content[${elementCount}]" id="elements-${elementCount}-content" class="form-input rounded-md shadow-sm mt-1 block w-full"/>
                </div>
                <div class="mb-4 hidden disabled" id="elements-${elementCount}-type-list" data-id="list">
                    <label for="elements[${elementCount}][content]" class="block text-sm font-medium text-redshift-200">Content</label>
                    <textarea name="elements-content[${elementCount}]" id="elements-${elementCount}-content" class="form-input rounded-md shadow-sm mt-1 block w-full"></textarea>
                </div>
                <div class="mb-4 hidden disabled" id="elements-${elementCount}-type-table" data-id="table">
                    <label for="elements[${elementCount}][content]" class="block text-sm font-medium text-redshift-200">Content</label>
                    <textarea name="elements-content[${elementCount}]" id="elements-${elementCount}-content" class="form-input rounded-md shadow-sm mt-1 block w-full"></textarea>
                </div>
                <div class="mb-4">
                    <x-button-redshift-outline type="button" class="remove-element-button">
                        Remove Element
                    </x-button-redshift-outline>
                </div>
            `;
            newElements.appendChild(newElement);
            elementCount++;

            newElement.querySelector('.remove-element-button').addEventListener('click', () => {
                newElement.remove();
            });

            newElement.querySelector(`select`).addEventListener('change', function() {
                const selectedType = this.value;
                //read values of select options and store them in an array
                const options = []
                for (let i = 1; i < this.options.length; i++) {
                    options.push(this.options[i].value);
                }
                // loop through the options and show the selected option and hide the rest
                options.forEach(type => {
                    const element = newElement.querySelector('[data-id="'+type+'"]');
                    if (type === selectedType) {
                        element.classList.remove('hidden', 'disabled');
                    } else {
                        element.classList.add('hidden', 'disabled');
                    }
                });
            });

        });
    </script>
</x-layouts.app>
