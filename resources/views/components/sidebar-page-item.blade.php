@props(['page', 'indent' => 0])

<li>
    <div class="flex w-full justify-between" style="padding-left: {{ $indent }}px;">
    <x-sidebar-list-item href="{{ route('pages.show', $page->slug) }}">
        <span class="ms-3">{{ $page->title }}</span>
    </x-sidebar-list-item>
    @if($page->children->isNotEmpty())
        <button type="button" aria-controls="dropdown-{{ $page->slug }}" data-collapse-toggle="dropdown-{{ $page->slug }}">
            <x-svgs.outline.arrows.angle-down class="transition-transform transform arrow"></x-svgs.outline.arrows.angle-down>
        </button>
    @endif
    </div>
    @if($page->children->isNotEmpty())
        <ul id="dropdown-{{ $page->slug }}" class="hidden py-2 space-y-2 pb-0">
            @foreach($page->children as $child)
                <x-sidebar-page-item :page="$child" :indent="$indent + 10" class="pl-11"></x-sidebar-page-item>
            @endforeach
        </ul>
    @endif
</li>
