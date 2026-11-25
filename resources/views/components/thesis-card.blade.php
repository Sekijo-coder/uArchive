@props([
    'thesis',
    'detailed' => false,
])

@php
    $authorNames = $thesis->authors->pluck('name')->join(', ', ' '.__('and').' ');
@endphp

<article {{ $attributes->class('relative flex flex-col gap-2') }}>
    <h3 class="text-base leading-snug font-medium text-neutral-900">
        <a
            href="{{ route('theses.show', $thesis) }}"
            class="rounded-sm transition-colors after:absolute after:inset-0 hover:text-accent-content"
            wire:navigate
        >{{ $thesis->title }}</a>
    </h3>

    @if ($authorNames !== '')
        <p class="text-sm text-neutral-600">{{ $authorNames }}</p>
    @endif

    <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-neutral-500">
        <span title="{{ $thesis->program->name }}">{{ $thesis->program->code }}</span>
        <span aria-hidden="true">&middot;</span>
        <span>{{ $thesis->year }}</span>
        @if ($detailed && $thesis->adviser)
            <span aria-hidden="true">&middot;</span>
            <span>{{ __('Adviser: :name', ['name' => $thesis->adviser->name]) }}</span>
        @endif
    </p>

    @if ($detailed)
        <p class="mt-1 text-sm leading-relaxed text-neutral-600">
            {{ Str::limit(Str::squish($thesis->abstract), 260) }}
        </p>
    @endif
</article>
