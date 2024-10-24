<x-layouts.app>
    <x-slot:title>
        | Dashboard
    </x-slot>
    <div class="grid gap-4">
        <div class="grid grid-cols-1">
            <div class="border-2 border-redshift-100 rounded-lg p-4">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
                <p class="text-gray-700 dark:text-gray-300">Welcome back, {{ Auth::user()->username }}!</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <x-button-redshift-outline type="submit">Logout</x-button-redshift-outline>
                </form>
            </div>
        </div>
        <div class="grid grid-cols-4 gap-4">
            <div class="border-2 border-redshift-100 rounded-lg p-4">1</div>
            <div class="border-2 border-redshift-100 rounded-lg p-4">1</div>
            <div class="border-2 border-redshift-100 rounded-lg p-4">1</div>
            <div class="border-2 border-redshift-100 rounded-lg p-4">1</div>
        </div>
    </div>
</x-layouts.app>
