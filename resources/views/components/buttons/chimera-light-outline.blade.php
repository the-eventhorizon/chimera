@props(['disabled' => false])
<button {{ $attributes->merge(['class' => 'text-chimera-200 hover:text-chimera-100 border border-chimera-200 hover:bg-chimera-200 focus:ring-4 focus:outline-none focus:ring-chimera-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center me-2 mb-2 disabled:cursor-not-allowed', 'disabled' => $disabled]) }}>
    {{ $slot }}
</button>
