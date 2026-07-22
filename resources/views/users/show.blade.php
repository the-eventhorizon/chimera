<x-layouts.app>
    <x-slot:title>
        | {{ $user->username }}
    </x-slot>

    <div class="space-y-3">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $user->username }}</h1>
        <p class="text-gray-700 dark:text-gray-300">Email: {{ $user->email }}</p>

        <div class="flex gap-2">
            <x-links.edit href="{{ route('users.edit', $user) }}">Edit</x-links.edit>
            <x-links.edit href="{{ route('users.index') }}">Back</x-links.edit>
        </div>
    </div>
</x-layouts.app>

