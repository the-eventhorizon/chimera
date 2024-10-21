<aside id="sidebar-multi-level-sidebar"
       class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
       aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-gray-50 dark:bg-gray-800">
        <ul class="space-y-2 font-medium">
            <li>
                <x-list-item href="{{ route('dashboard') }}">
                    <x-svgs.solid.general.chart-pie></x-svgs.solid.general.chart-pie>
                    <span class="ms-3">Dashboard</span>
                </x-list-item>
            </li>
            <li>
                <div class="flex w-full justify-between">
                    <x-list-item href="{{ route('pages.index') }}">
                        <x-svgs.solid.general.book-open></x-svgs.solid.general.book-open>
                        <span class="ms-3">Pages</span>
                    </x-list-item>
                    <button type="button" aria-controls="dropdown-pages" data-collapse-toggle="dropdown-pages">
                        <x-svgs.outline.arrows.angle-down
                            class="transition-transform transform arrow"></x-svgs.outline.arrows.angle-down>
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
        </ul>
    </div>
</aside>

