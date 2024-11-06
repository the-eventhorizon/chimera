<li>
    <div class="grid grid-cols-3 justify-between gap-1">
        <div class="col-span-2">
            <x-list-item href="{{ route('themes.show', ['theme' => $theme]) }}">
                <span class="ms-3">{{ $theme->name }}</span>
            </x-list-item>
        </div>
        <div class="col-span-1 flex space-x-2">
            <form action="{{ route('themes.activate', ['theme' => $theme]) }}" method="POST">
                @csrf
                @method('PATCH')
                <x-buttons.redshift-light-outline type="submit" :disabled="$theme->isActive()">
                    <x-svgs.outline.general.check class="w-4 h-4 mr-1"/>
                    {{ $theme->isActive() ? 'Activated' : 'Activate' }}
                </x-buttons.redshift-light-outline>
            </form>
            <form action="{{ route('themes.destroy', $theme) }}" method="POST">
                @csrf
                @method('DELETE')
                <x-buttons.redshift-full type="submit">
                    <x-svgs.solid.general.trash-bin class="w-4 h-4 mr-1"/>
                    Delete
                </x-buttons.redshift-full>
            </form>
        </div>
    </div>
</li>
