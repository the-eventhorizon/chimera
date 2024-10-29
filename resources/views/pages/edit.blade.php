<x-layouts.app>
    <x-slot:title>
        | Edit Page
    </x-slot>
    <form action="{{ route('pages.update', ['page' => $page]) }}" method="POST">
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
            <x-buttons.redshift-light-outline type="button" id="add-element-button">
                <x-svgs.solid.general.circle-plus class="h-5 w-5 mr-2"/>
                Add Element
            </x-buttons.redshift-light-outline>
        </div>
        <div class="mb-4">
            <x-buttons.redshift-outline type="submit">
                <x-svgs.solid.general.floppy-disk-alt class="h-5 w-5 mr-2"/>
                Update
            </x-buttons.redshift-outline>
        </div>
    </form>
    <script>
        const addElementButton = document.getElementById('add-element-button');
        const newElements = document.getElementById('new-elements');
        let elementCount = 0;
        addElementButton.addEventListener('click', () => {

            fetch(`/new-element?elementCount=${elementCount}`)
                .then(response => response.text())
                .then(html => {
                    const newElement = document.createElement('div');
                    newElement.classList.add('grid', 'grid-cols-12', 'gap-x-8');
                    newElement.setAttribute('data-order', elementCount.toString());
                    newElement.id = `element-${elementCount}`;
                    newElement.innerHTML = html;
                    newElements.appendChild(newElement);
                    elementCount++;

                    newElement.querySelector('.remove-element-button').addEventListener('click', () => {
                        newElement.remove();
                    });

                    const select = newElement.querySelector(`select`);
                    select.addEventListener('change', () => {
                        const selectedType = select.value;
                        const options = [];
                        for (let i = 1; i < select.options.length; i++) {
                            options.push(select.options[i].value);
                        }
                        options.forEach(type => {
                            const element = newElement.querySelector(`[data-type="${type}"]`);
                            if (type === selectedType) {
                                element.classList.remove('hidden');
                                element.querySelector('.form-input').removeAttribute('disabled');
                            } else {
                                element.classList.add('hidden');
                                element.querySelector('.form-input').setAttribute('disabled', 'disabled');
                            }
                        });
                    });
                    newElement.querySelector('#order-up').addEventListener('click', () => {
                        const prevElement = newElement.previousElementSibling;
                        if (prevElement) {
                            newElements.insertBefore(newElement, prevElement);
                            updateElementOrder();
                        }
                    });

                    newElement.querySelector('#order-down').addEventListener('click', () => {
                        const nextElement = newElement.nextElementSibling;
                        if (nextElement) {
                            newElements.insertBefore(nextElement, newElement);
                            updateElementOrder();
                        }
                    });
                });
        });

        function updateElementOrder() {
            Array.from(newElements.children).forEach((element, index) => {
                element.setAttribute('data-order', index.toString());
                element.id = `element-${index}`;
                const nameInput = element.querySelector(`input[name^="elements["]`);
                const typeSelect = element.querySelector(`select[name^="elements["]`);
                const contentInputs = element.querySelectorAll(`textarea[name^="elements["], input[name^="elements["], input[type="file"][name^="elements["]`);

                if (nameInput) nameInput.name= `elements[${index}][name]`;
                if (typeSelect) typeSelect.name = `elements[${index}][type]`;
                contentInputs.forEach(input => {
                    const name = input.name.replace(/\[\d+]/, `[${index}]`);
                    input.name = name;
                    input.id= name;
                });
            });
        }
    </script>
</x-layouts.app>
