@props(['active'=>false])

<a {{ $attributes }}
    class="{{ $active ? 'rounded-xl bg-blue-900 px-3 py-2 text-sm font-medium text-white' : 'rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-blue-700 hover:text-white' }}"
    aria-current="{{ $active ? 'page' : false }}">{{ $slot }}
</a>
