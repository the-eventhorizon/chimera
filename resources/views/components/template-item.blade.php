<li>
    <div class="grid grid-cols-3 justify-between gap-1">
        <div class="col-span-2">
        <x-list-item type="div">
            <span class="ms-3">{{ $template->name }}</span>
        </x-list-item>
        </div>
        <div class="col-span-1">
            <form action="{{ route('templates.destroy', $template) }}" method="POST">
                @csrf
                @method('DELETE')
                <x-buttons.redshift-full type="submit">Delete</x-buttons.redshift-full>
            </form>
        </div>
    </div>
</li>
