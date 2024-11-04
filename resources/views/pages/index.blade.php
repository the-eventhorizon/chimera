<x-layouts.app>
    <x-slot:title>
        | Pages
    </x-slot>
    <ul class="space-y-2 font-medium">
        @foreach($parents as $page)
            <x-page-item :page="$page"/>
        @endforeach
    </ul>
</x-layouts.app>
