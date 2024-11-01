<div id="new-setting-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-redshift-200 rounded-lg shadow">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold text-redshift-100">
                    New Setting
                </h3>
                <button type="button" class="text-redshift-400 bg-transparent hover:bg-redshift-500 hover:text-redshift-200 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="new-setting-modal">
                    <x-svgs.outline.general.close class="w-5 h-5"/>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5 space-y-4">
                <form action="{{ route('settings.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Name
                        </label>
                        <input type="text" name="name" id="name" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old('name') }}" />
                    </div>
                    <div class="mb-4">
                        <label for="value" class="block text-sm font-medium text-gray-700">
                            Value
                        </label>
                        <input type="text" name="value" id="value" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old('value') }}" />
                    </div>
                    <div class="mb-4">
                        <x-buttons.redshift-dark-full type="submit">Save</x-buttons.redshift-dark-full>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
