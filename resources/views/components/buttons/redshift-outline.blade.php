<button {{ $attributes->merge(['class' => 'text-redshift-500 hover:text-redshift-200 border border-redshift-500 hover:bg-redshift-500 focus:ring-4 focus:outline-none focus:ring-redshift-300 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center text-center me-2 mb-2']) }}>
    {{ $slot }}
</button>
