@props(['type' => 'a'])

@if($type == 'a')
    <a class="flex items-center p-2 text-chimera-200 rounded-lg hover:bg-chimera-200 hover:text-chimera-100 group w-full" {{ $attributes }}>
        {{ $slot }}
    </a>
@else
    <div class=" border flex items-center p-2 rounded-lg bg-chimera-200 text-chimera-100 group w-full" {{ $attributes }}>
        {{ $slot }}
    </div>
@endif
