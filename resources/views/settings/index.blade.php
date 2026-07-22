<x-layouts.app>
    <x-slot:title>
        | Settings
    </x-slot>
    <x-slot:scripts>
        @vite('resources/js/newSettingModal.js')
    </x-slot>
    <h1 class="text-chimera-200">Settings</h1>
    <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        @method('PUT')
        @foreach($settings as $setting)
            <div class="mb-4">
                <label for="{{ $setting->slug }}" class="block text-sm font-medium text-gray-700">
                    {{ $setting->name }}
                </label>
                <input type="hidden" name="setting[{{ $setting->slug }}][slug]" value="{{ $setting->slug }}">
                <input type="text" name="setting[{{ $setting->slug }}][value]" id="setting[{{ $setting->slug }}]" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ $setting->value }}" />
            </div>
        @endforeach
        <div class="mb-4">
            <x-buttons.chimera-light-outline type="submit">Save</x-buttons.chimera-light-outline>
        </div>
    </form>
    <x-buttons.chimera-light-outline type="button" id="new-setting">
        <x-svgs.outline.general.plus class="h-5 w-5 mr-2"/>
        New Setting
    </x-buttons.chimera-light-outline>
    <x-modals.new-setting />
</x-layouts.app>
