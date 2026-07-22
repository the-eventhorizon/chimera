<x-layouts.app>
    <x-slot:title>
        | Users
    </x-slot>

    <div class="mb-4">
        <x-links.edit href="{{ route('users.create') }}">Create User</x-links.edit>
    </div>

    <ul class="space-y-2 font-medium">
        @foreach($users as $user)
            <li>
                <div class="grid grid-cols-3 justify-between gap-1">
                    <div class="col-span-2">
                        <x-list-item href="{{ route('users.show', $user) }}">
                            <span class="ms-3">{{ $user->username }} ({{ $user->email }})</span>
                        </x-list-item>
                    </div>
                    <div class="col-span-1 flex gap-2">
                        <x-links.edit href="{{ route('users.edit', $user) }}">Edit</x-links.edit>
                        <form action="{{ route('users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-buttons.chimera-full type="submit">Delete</x-buttons.chimera-full>
                        </form>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</x-layouts.app>

