@props([
    'title',
    'message' => null,
    'actionLabel' => null,
    'actionUrl' => null,
    'icon' => 'inbox',
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-slate-300 bg-white text-center '.($compact ? 'p-6' : 'p-10')]) }}>
    <span class="material-symbols-outlined text-4xl text-slate-400">{{ $icon }}</span>
    <p class="mt-3 font-semibold text-slate-800">{{ $title }}</p>

    @if ($message)
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">{{ $message }}</p>
    @endif

    @if ($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="mt-4 inline-flex rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">{{ $actionLabel }}</a>
    @endif

    @if (! $slot->isEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>
