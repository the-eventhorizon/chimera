@props(['page', 'indent' => 0, 'isSidebar' => false])

<li>
    <div class="flex w-full justify-between" style="padding-left: {{ $indent }}px;">
    <x-list-item href="{{ route('pages.show', $page->slug) }}">
        <span class="ms-3">{{ $page->title }}</span>
    </x-list-item>
    @if($page->children->isNotEmpty())
        <button type="button" aria-controls="dropdown-{{ $page->slug }}" data-collapse-toggle="{{ $isSidebar ? 'sidebar-' : '' }}dropdown-{{ $page->slug }}" class="rounded-lg px-2 text-redshift-200 hover:text-redshift-100 hover:bg-redshift-200">
            <x-svgs.outline.arrows.angle-down class="transition-transform transform arrow"></x-svgs.outline.arrows.angle-down>
        </button>
    @endif
    </div>
    @if($page->children->isNotEmpty())
        <ul id="{{ $isSidebar ? 'sidebar-' : '' }}dropdown-{{ $page->slug }}" class="hidden py-2 space-y-2 pb-0 transition-transform transform">
            @foreach($page->children as $child)
                <x-page-item :page="$child" :indent="$indent + 10" :is-sidebar="$isSidebar" class="pl-11"></x-page-item>
            @endforeach
        </ul>
    @endif
</li>
