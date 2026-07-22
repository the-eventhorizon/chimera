<x-layouts.app>
    <x-slot:title>
        | Edit User
    </x-slot>

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old('username', $user->username) }}" required>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" class="form-input rounded-md shadow-sm mt-1 block w-full" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700">New Password (optional)</label>
            <input type="password" name="password" id="password" class="form-input rounded-md shadow-sm mt-1 block w-full">
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input rounded-md shadow-sm mt-1 block w-full">
        </div>

        <x-buttons.chimera-light-outline type="submit">Update</x-buttons.chimera-light-outline>
    </form>
</x-layouts.app>

