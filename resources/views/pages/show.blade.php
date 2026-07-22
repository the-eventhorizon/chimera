<x-layouts.app>
    <x-slot:title>
        | {{ $page->title }}
    </x-slot>

    <div class="flex gap-2 mb-4">
        <x-links.edit href="{{ route('pages.edit', ['page' => $page]) }}">Edit Page</x-links.edit>
        <x-links.edit href="{{ route('elements.create', ['page' => $page]) }}">Add Element</x-links.edit>
    </div>

    <ul class="space-y-2 font-medium">
        @forelse($page->elements as $element)
            <li>
                <div class="grid grid-cols-3 gap-2">
                    <x-list-item type="div" class="col-span-2">
                        <span class="ms-3">{{ $element->name }} ({{ $element->type }})</span>
                    </x-list-item>
                    <div class="col-span-1 flex gap-2">
                        <x-links.edit href="{{ route('elements.edit', ['page' => $page, 'element' => $element]) }}">Edit</x-links.edit>
                        <form action="{{ route('elements.destroy', ['page' => $page, 'element' => $element]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-buttons.chimera-full type="submit">Delete</x-buttons.chimera-full>
                        </form>
                    </div>
                </div>
            </li>
        @empty
            <li>
                <x-list-item type="div">
                    <span class="ms-3">No elements added yet.</span>
                </x-list-item>
            </li>
        @endforelse
    </ul>
</x-layouts.app>
