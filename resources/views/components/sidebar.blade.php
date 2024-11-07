<aside id="sidebar-multi-level-sidebar"
       class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0 shadow-lg shadow-redshift-400"
       aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-redshift-100">
        <a href="{{ route('dashboard') }}" class="flex items-center ps-2.5 mb-5">
            <img src="{{ asset('https://cdn.redshift-cms.com/img/logo_with_icon.png') }}" class="h-6 me-3 sm:h-12" alt="Redshift Logo" />
        </a>
        <ul class="space-y-2 font-medium">
            <li>
                <x-list-item href="{{ route('dashboard') }}">
                    <x-svgs.solid.general.chart-pie class="text-redshift-500 hover:text-redshift-400 w-6 h-6"></x-svgs.solid.general.chart-pie>
                    <span class="ms-3">Dashboard</span>
                </x-list-item>
            </li>
            <li>
                <div class="flex w-full justify-between">
                    <x-list-item href="{{ route('pages.index') }}">
                        <x-svgs.solid.general.book-open class="text-redshift-500 hover:text-redshift-400 w-6 h-6"></x-svgs.solid.general.book-open>
                        <span class="ms-3">Pages</span>
                    </x-list-item>
                    <button type="button" aria-controls="dropdown-pages" data-collapse-toggle="dropdown-pages" class="arrow rounded-lg px-2 text-redshift-200 hover:text-redshift-100 hover:bg-redshift-200">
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
        </ul>
    </div>
</aside>

