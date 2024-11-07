<x-layouts.auth>
    <x-slot:title>
        | Login
    </x-slot>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="email" class="block mb-2 text-sm font-medium text-redshift-100">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="password" class="block mb-2 text-sm font-medium text-redshift-100">Password</label>
            <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <x-buttons.redshift-dark-full type="submit">Login</x-buttons.redshift-dark-full>
    </form>
</x-layouts.auth>
