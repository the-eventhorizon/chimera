<x-layouts.app>
    <x-slot:title>
        | Edit Page
    </x-slot>
    <x-slot:scripts>
        @vite(['resources/js/checkSelectedOption.js', 'resources/js/createNewElements.js'])
    </x-slot>
    <form action="{{ route('pages.update', ['page' => $page]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-chimera-200">Title</label>
            <input type="text" name="title" id="title" class="form-input rounded-md shadow-sm mt-1 block w-full"
                   value="{{ $page->title }}"/>
            @error('title')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="parent" class="block text-sm font-medium text-chimera-200">Parent page</label>
            <select name="parent" id="parent" class="form-select rounded-md shadow-sm mt-1 block w-full">
                <option value="">root</option>
                @php
                    function renderPageOptions($parents, $selected, $prefix = ''): void {
                        foreach ($parents as $page) {
                            echo "<option value=\"{$page->id}\" " . ($selected == $page ? 'selected' : '') . ">{$prefix} {$page->title}</option>";
                            if ($page->children) {
                            renderPageOptions($page->children, $selected, $prefix . '--');
                        }
                    }
                }
                @endphp
                @php renderPageOptions($parents, $page->parent) @endphp
            </select>
        </div>
        <div class="mb-4">
            <label for="template" class="block text-sm font-medium text-chimera-200">Template</label>
            <select name="template" id="template" class="form-select rounded-md shadow-sm mt-1 block w-full">
                <option value="">Select a template</option>
                <option value="_new" @selected(old('template') == '_new')>New Template</option>
                @foreach($templates as $template)
                    <option
                        value="{{ $template->id }}" @selected((string) old('template', $page->template_id) === (string) $template->id)>{{ $template->name }}</option>
                @endforeach
            </select>
        </div>
        <div id="new-template" class="hidden">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-chimera-200">Name</label>
                <input type="text" name="name" id="name" class="form-input rounded-md shadow-sm mt-1 block w-full"
                       value="{{ old('name') }}" disabled="disabled"/>
            </div>
        </div>
        <div id="new-elements">

        </div>
        <div class="mb-4">
            <x-buttons.chimera-light-outline type="button" id="add-element-button">
                <x-svgs.solid.general.circle-plus class="h-5 w-5 mr-2"/>
                Add Element
            </x-buttons.chimera-light-outline>
        </div>
        <div class="mb-4">
            <x-buttons.chimera-outline type="submit">
                <x-svgs.solid.general.floppy-disk-alt class="h-5 w-5 mr-2"/>
                Update
            </x-buttons.chimera-outline>
        </div>
    </form>
</x-layouts.app>
