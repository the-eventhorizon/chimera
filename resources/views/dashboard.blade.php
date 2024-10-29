<x-layouts.app>
    <x-slot:title>
        | Dashboard
    </x-slot>
    <div class="grid gap-4">
        <div class="grid grid-cols-1">
            <x-col height="auto" type="div">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
                <p class="text-gray-700 dark:text-gray-300">Welcome back, {{ Auth::user()->username }}!</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <x-buttons.redshift-outline type="submit">Logout</x-buttons.redshift-outline>
                </form>
            </x-col>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <x-col class="group flex items-center justify-center flex-col transition-transform hover:scale-102" href="{{ route('users.index') }}">
                <x-svgs.solid.user.users
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.user.users>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Users</p>
                <span class="text-gray-700 dark:text-gray-300">Total: {{ \App\Models\User::all()->count() }}</span>
            </x-col>
            <x-col class="group flex items-center justify-center flex-col transition-transform hover:scale-102" href="{{ route('pages.index') }}">
                <x-svgs.solid.files-folders.file
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.files-folders.file>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Pages</p>
                <span class="text-gray-700 dark:text-gray-300">Total: {{ \App\Models\Page::all()->count() }}</span>
            </x-col>
            <x-col class="group flex items-center justify-center flex-col transition-transform hover:scale-102" href="{{ route('elements.create', ['page' => 1]) }}">
                <x-svgs.solid.general.grid
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.general.grid>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Elements</p>
                <span class="text-gray-700 dark:text-gray-300">Total: {{ \App\Models\Element::all()->count() }}</span>
            </x-col>
            <x-col class="group flex flex-col items-center justify-center transition-transform hover:scale-102" href="{{ route('media') }}">
                <x-svgs.solid.files-folders.folder
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.files-folders.folder>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Media</p>
            </x-col>
            <x-col class="group flex items-center justify-center flex-col transition-transform hover:scale-102" href="{{ route('settings.index') }}">
                <x-svgs.solid.general.cog
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.general.cog>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Settings</p>
            </x-col>
            <x-col class="group flex flex-col items-center justify-center transition-transform hover:scale-102" href="{{ route('logs') }}">
                <x-svgs.solid.files-folders.file-code
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.files-folders.file-code>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Logs</p>
            </x-col>
            <x-col class="group flex flex-col items-center justify-center transition-transform hover:scale-102" href="{{ route('activity') }}">
                <x-svgs.outline.general.chart
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.outline.general.chart>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Activity</p>
            </x-col>
            <x-col class="group flex flex-col items-center justify-center transition-transform hover:scale-102" href="{{ route('reports') }}">
                <x-svgs.solid.files-folders.file-pen
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.files-folders.file-pen>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Reports</p>
            </x-col>
            <x-col class="group flex flex-col items-center justify-center transition-transform hover:scale-102" href="{{ route('help') }}">
                <x-svgs.solid.general.question-circle
                    class="w-24 text-redshift-500 transition-colors group-hover:text-redshift-400"></x-svgs.solid.general.question-circle>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white">Help</p>
            </x-col>
        </div>
    </div>
</x-layouts.app>
