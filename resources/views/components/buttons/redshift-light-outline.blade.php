@props(['disabled' => false])
<button {{ $attributes->merge(['class' => 'text-redshift-200 hover:text-redshift-100 border border-redshift-200 hover:bg-redshift-200 focus:ring-4 focus:outline-none focus:ring-redshift-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center me-2 mb-2 disabled:cursor-not-allowed', 'disabled' => $disabled]) }}>
    {{ $slot }}
</button>
