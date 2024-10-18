<x-layouts.app>
    <x-slot:title>
        | Dashboard
    </x-slot>
    <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
    <p class="text-gray-700 dark:text-gray-300">Welcome back, {{ Auth::user()->username }}!</p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-primary">Logout</button>
    </form>
</x-layouts.app>
