@props(['familia', 'id'])

<a href="{{ route('familias-profesionales.show', $id) }}" class="flex min-h-16 items-center gap-4 rounded-xl border border-gray-200 bg-white px-4 py-3 text-gray-900 shadow-sm transition hover:shadow-md">
    <span class="w-10 shrink-0 font-mono text-xs font-medium">{{ $familia->codigo }}</span>
    <span class="flex-1 font-medium lowercase first-letter:uppercase">{{ $familia->nombre }}</span>
    <i class="bi bi-chevron-right text-gray-500" aria-hidden="true"></i>
</a>
