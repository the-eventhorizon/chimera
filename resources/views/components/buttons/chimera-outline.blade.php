<button {{ $attributes->merge(['class' => 'text-chimera-500 hover:text-chimera-200 border border-chimera-500 hover:bg-chimera-500 focus:ring-4 focus:outline-none focus:ring-chimera-300 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center text-center me-2 mb-2']) }}>
    {{ $slot }}
</button>
