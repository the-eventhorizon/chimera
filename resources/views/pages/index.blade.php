<x-layouts.app>
    <x-slot:title>
        | Pages
    </x-slot>
    <ul class="space-y-2 font-medium">
        @foreach($parents as $page)
            <x-page-item :page="$page"></x-page-item>
        @endforeach
    </ul>
</x-layouts.app>
