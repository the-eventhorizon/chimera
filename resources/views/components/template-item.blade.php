<li>
    <div class="grid grid-cols-3 justify-between gap-1">
        <div class="col-span-2">
        <x-list-item href="{{ route('templates.show', $template) }}">
            <span class="ms-3">{{ $template->name }}</span>
        </x-list-item>
        </div>
        <div class="col-span-1 flex gap-2">
            <x-links.edit href="{{ route('templates.edit', $template) }}">Edit</x-links.edit>
            <form action="{{ route('templates.destroy', $template) }}" method="POST">
                @csrf
                @method('DELETE')
                <x-buttons.chimera-full type="submit">Delete</x-buttons.chimera-full>
            </form>
        </div>
    </div>
</li>
