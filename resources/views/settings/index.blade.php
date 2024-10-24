<x-layouts.app>
    <x-slot:title>
        | Settings
    </x-slot>
    <h1>Settings</h1>
    <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        @method('PUT')
        @foreach($settings as $key => $value)
            <div class="mb-4">
                <label for="{{ $key }}" class="block text-sm font-medium text-gray-700">
                    {{ ucwords(str_replace('_', ' ', $key)) }}
                </label>
                <input type="text" name="{{ $key }}" id="{{ $key }}" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old($key, $value) }}" />
            </div>
        @endforeach
    </form>
</x-layouts.app>
