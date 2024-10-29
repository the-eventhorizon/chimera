<x-layouts.app>
    <x-slot:title>
        | Home
    </x-slot>
    <h1>Home</h1>
    @guest
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endguest
    @auth
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            @method('DELETE')
            <x-buttons.redshift-outline type="submit">Logout</x-buttons.redshift-outline>
        </form>
    @endauth
</x-layouts.app>
