<button {{ $attributes->merge(['class' => 'text-slate-100  bg-blue-900 hover:bg-blue-700 px-3 py-2 rounded-lg transition-colors ease-linear shadow-lg']) }}>
    {{ $slot }}
</button>
