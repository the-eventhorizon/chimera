<aside id="sidebar-multi-level-sidebar"
       class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0 shadow-lg shadow-chimera-400"
       aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-chimera-100">
        <a href="{{ route('dashboard') }}" class="flex items-center ps-2.5 mb-5">
            <img src="{{ asset('https://cdn.chimera-cms.com/img/logo_with_icon.png') }}" class="h-6 me-3 sm:h-12" alt="Chimera Logo" />
        </a>
        <ul class="space-y-2 font-medium">
            <li>
                <x-list-item href="{{ route('dashboard') }}">
                    <x-svgs.solid.general.chart-pie class="text-chimera-500 hover:text-chimera-400 w-6 h-6"></x-svgs.solid.general.chart-pie>
                    <span class="ms-3">Dashboard</span>
                </x-list-item>
            </li>
            <li>
                <div class="flex w-full justify-between">
                    <x-list-item href="{{ route('pages.index') }}">
                        <x-svgs.solid.general.book-open class="text-chimera-500 hover:text-chimera-400 w-6 h-6"></x-svgs.solid.general.book-open>
                        <span class="ms-3">Pages</span>
                    </x-list-item>
                    <button type="button" aria-controls="dropdown-pages" data-collapse-toggle="dropdown-pages" class="arrow rounded-lg px-2 text-chimera-200 hover:text-chimera-100 hover:bg-chimera-200">
                        <x-svgs.outline.arrows.angle-down
                            class="transition-transform transform w-6 h-6"/>
                    </button>
                </div>
                <ul id="dropdown-pages" class="hidden py-2 space-y-2 transition-transform transform">
                    <li>
                        <x-list-item href="{{ route('pages.create') }}" class="pl-11">
                            <span class="ms-3">Add New</span>
                        </x-list-item>
                    </li>
                    @foreach($parents as $parent)
                        <x-page-item :page="$parent" :indent="0" :is-sidebar="true"></x-page-item>
                    @endforeach
                </ul>
            </li>
            <li>
                <x-list-item href="{{ route('templates.index') }}">
                    <x-svgs.solid.general.grid class="text-chimera-500 hover:text-chimera-400 w-6 h-6"></x-svgs.solid.general.grid>
                    <span class="ms-3">Templates</span>
                </x-list-item>
            </li>
            <li>
                <x-list-item href="{{ route('themes.index') }}">
                    <x-svgs.solid.files-folders.folder class="text-chimera-500 hover:text-chimera-400 w-6 h-6"></x-svgs.solid.files-folders.folder>
                    <span class="ms-3">Themes</span>
                </x-list-item>
            </li>
            <li>
                <x-list-item href="{{ route('users.index') }}">
                    <x-svgs.solid.user.users class="text-chimera-500 hover:text-chimera-400 w-6 h-6"></x-svgs.solid.user.users>
                    <span class="ms-3">Users</span>
                </x-list-item>
            </li>
            <li>
                <x-list-item href="{{ route('settings.index') }}">
                    <x-svgs.solid.general.cog class="text-chimera-500 hover:text-chimera-400 w-6 h-6"></x-svgs.solid.general.cog>
                    <span class="ms-3">Settings</span>
                </x-list-item>
            </li>
        </ul>
    </div>
</aside>

