<div class="col-span-9">
    <div class="mb-4">
        <label for="elements[{{ $elementCount }}][name]" class="block text sm font-medium text-redshift-200">Name</label>
        <input type="text" name="elements[{{ $elementCount }}][name]" id="elements[{{ $elementCount }}][name]"
               class="form-input rounded-md shadow-sm mt-1 block w-full"/>
    </div>
    <div class="mb-4">
        <label for="elements[{{ $elementCount }}][type]" class="block text sm font-medium text-redshift-200">Type</label>
        <select name="elements[{{ $elementCount }}][type]" id="elements[{{ $elementCount }}][type]"
                class="form-select rounded-md shadow-sm mt-1 block w-full">
            <option value="select">Select a type</option>
            <option value="wysiwyg">WYSIWYG</option>
            <option value="plain-text">Plain Text</option>
            <option value="heading">Heading</option>
            <option value="image">Image</option>
            <option value="list">List</option>
            <option value="table">Table</option>
        </select>
    </div>
</div>
<div class="grid col-span-1 items-center justify-start mt-3">
    <x-buttons.redshift-outline type="button" class="remove-element-button">
        <x-svgs.solid.general.trash-bin class="h-5 w-5 my-2"/>
    </x-buttons.redshift-outline>
</div>
<div class=" grid col-span-2 items-center justify-between mt-3">
    <x-buttons.redshift-outline type="button" id="order-up">
        <x-svgs.outline.arrows.angle-up class="h-5 w-5 my-2"/>
    </x-buttons.redshift-outline>
    <x-buttons.redshift-outline type="button" id="order-down">
        <x-svgs.outline.arrows.angle-down class="h-5 w-5 my-2"/>
    </x-buttons.redshift-outline>
</div>
<div class="col-span-9">
    <div class="mb-4 hidden" id="elements-{{ $elementCount }}-type-wysiwyg" data-type="wysiwyg">
        <label for="elements[{{ $elementCount }}][content]"
               class="block text-sm font-medium text-redshift-200">Content</label>
        <textarea name="elements[{{ $elementCount }}][content]" id="elements[{{ $elementCount }}][content]"
                  class="form-input rounded-md shadow-sm mt-1 block w-full" disabled></textarea>
    </div>
    <div class="mb-4 hidden" id="elements-{{ $elementCount }}-type-plain-text" data-type="plain-text">
        <label for="elements[{{ $elementCount }}][content]"
               class="block text-sm font-medium text-redshift-200">Content</label>
        <textarea name="elements[{{ $elementCount }}][content]" id="elements[{{ $elementCount }}][content]"
                  class="form-input rounded-md shadow-sm mt-1 block w-full" disabled></textarea>
    </div>
    <div class="mb-4 hidden" id="elements-{{ $elementCount }}-type-heading" data-type="heading">
        <label for="elements[{{ $elementCount }}][content]"
               class="block text-sm font-medium text-redshift-200">Content</label>
        <input type="text" name="elements[{{ $elementCount }}][content]" id="elements[{{ $elementCount }}][content]"
               class="form-input rounded-md shadow-sm mt-1 block w-full" disabled/>
    </div>
    <div class="mb-4 hidden" id="elements-{{ $elementCount }}-type-image" data-type="image">
        <label for="elements[{{ $elementCount }}][content]"
               class="block text-sm font-medium text-redshift-200">Content</label>
        <input type="file" name="elements[{{ $elementCount }}][content]" id="elements[{{ $elementCount }}][content]"
               class="form-input rounded-md shadow-sm mt-1 block w-full" disabled/>
    </div>
    <div class="mb-4 hidden" id="elements-{{ $elementCount }}-type-list" data-type="list">
        <label for="elements[{{$elementCount}}][content]"
               class="block text-sm font-medium text-redshift-200">Content</label>
        <textarea name="elements[{{ $elementCount }}][content]" id="elements[{{ $elementCount }}][content]"
                  class="form-input rounded-md shadow-sm mt-1 block w-full" disabled></textarea>
    </div>
    <div class="mb-4 hidden" id="elements-{{ $elementCount }}-type-table" data-type="table">
        <label for="elements[{{ $elementCount }}][content]"
               class="block text-sm font-medium text-redshift-200">Content</label>
        <textarea name="elements[{{ $elementCount }}][content]" id="elements[{{ $elementCount }}][content]"
                  class="form-input rounded-md shadow-sm mt-1 block w-full" disabled></textarea>
    </div>
</div>
