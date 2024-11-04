@props(['type' => 'a'])

@if($type == 'a')
    <a class="flex items-center p-2 text-redshift-200 rounded-lg hover:bg-redshift-200 hover:text-redshift-100 group w-full" {{ $attributes }}>
        {{ $slot }}
    </a>
@else
    <div class=" border flex items-center p-2 rounded-lg bg-redshift-200 text-redshift-100 group w-full" {{ $attributes }}>
        {{ $slot }}
    </div>
@endif
