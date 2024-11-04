<x-layouts.app>
    <x-slot:title>
        | Create Template
    </x-slot>
    <form action="{{ route('templates.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-redshift-200">Name</label>
            <input type="text" name="name" id="name" class="form-input rounded-md shadow-sm mt-1 block w-full"
                   value="{{ old('name') }}"/>
            @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <x-buttons.redshift-light-outline type="submit">Create</x-buttons.redshift-light-outline>
        </div>
    </form>
</x-layouts.app>
