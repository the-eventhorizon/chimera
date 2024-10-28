@props(['height' => 80, 'type' => 'link'])

@if($type == 'link')
    <a {{ $attributes->merge(['class' => 'bg-redshift-200 border-2 border-redshift-100 rounded-lg p-4 h-'.$height]) }}>
        {{ $slot }}
    </a>
@else
    <div {{ $attributes->merge(['class' => 'bg-redshift-200 border-2 border-redshift-100 rounded-lg p-4 h-'.$height]) }}>
        {{ $slot }}
    </div>
@endif
