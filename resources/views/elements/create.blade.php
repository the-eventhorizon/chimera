<x-layouts.app>
    <x-slot:title>
        | Create
    </x-slot>
    <div class="grid gap-4">
        <div class="grid grid-cols-1">
            <div class="bg-redshift-200 border-2 border-redshift-100 rounded-lg p-4">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Create</h1>
                <p class="text-gray-700 dark:text-gray-300">Create a new element.</p>
                <form action="{{ route('elements.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-4">
                        <div class="mb-4">
                            <label for="name" class="text-gray-700">Name</label>
                            <input type="text" name="name" id="name" class="w-full p-2 border-2 border-redshift-100 rounded-lg" required>
                        </div>
                        <div class="mb-4">
                            <label for="type" class="text-gray-700">Type</label>
                            <select name="type" id="type" class="w-full p-2 border-2 border-redshift-100 rounded-lg" required>
                                <option value="" selected disabled>Select a type</option>
                                <option value="wysiwyg">WYSIWYG</option>
                                <option value="plain-text">Plain Text</option>
                                <option value="heading">Heading</option>
                                <option value="image">Image</option>
                                <option value="list">List</option>
                                <option value="table">Table</option>
                            </select>
                        </div>
                        <div class="mb-4 hidden disabled" id="type-wysiwyg">
                            <label for="content-type-wysiwyg" class="text-gray-700">Content</label>
                            <textarea name="content" id="content-type-wysiwyg" class="w-full p-2 border-2 border-redshift-100 rounded-lg"></textarea>
                        </div>
                        <div class="mb-4 hidden disabled" id="type-plain-text">
                            <label for="content-type-plain-text" class="text-gray-700">Content</label>
                            <textarea name="content" id="content-type-plain-text" cols="30" rows="10" class="w-full p-2 border-2 border-redshift-100 rounded-lg"></textarea>
                        </div>
                        <div class="mb-4 hidden disabled" id="type-heading">
                            <label for="content-type-heading" class="text-gray-700">Content</label>
                            <input type="text" name="content" id="content-type-heading" class="w-full p-2 border-2 border-redshift-100 rounded-lg">
                        </div>
                        <div class="mb-4 hidden disabled" id="type-image">
                            <label for="content-type-image" class="text-gray-700">Content</label>
                            <input type="file" name="content" id="content-type-image" class="w-full p-2 border-2 border-redshift-100 rounded-lg">
                        </div>
                        <div class="mb-4 hidden disabled" id="type-list">
                            <label for="content-type-list" class="text-gray-700">Content</label>
                            <textarea name="content" id="content-type-list" cols="30" rows="10" class="w-full p-2 border-2 border-redshift-100 rounded-lg"></textarea>
                        </div>
                        <div class="mb-4 hidden disabled" id="type-table">
                            <label for="content-type-table" class="text-gray-700">Content</label>
                            <textarea name="content" id="content-type-table" cols="30" rows="10" class="w-full p-2 border-2 border-redshift-100 rounded-lg"></textarea>
                        </div>
                        <div class="mb-4">
                            <x-buttons.redshift-dark-full type="submit">Create</x-buttons.redshift-dark-full>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('type').addEventListener('change', function() {
            const selectedType = this.value;
            const contentTypes = ['wysiwyg', 'plain-text', 'heading', 'image', 'list', 'table'];
            contentTypes.forEach(type => {
                const element = document.getElementById(`content-type-${type}`);
                if (type === selectedType) {
                    element.classList.remove('hidden');
                } else {
                    element.classList.add('hidden');
                }
            });
        });
    </script>
</x-layouts.app>
