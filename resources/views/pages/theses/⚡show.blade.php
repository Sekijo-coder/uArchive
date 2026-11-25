<?php

use App\Models\Thesis;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::public')] class extends Component
{
    public Thesis $thesis;

    public function mount(): void
    {
        Gate::authorize('view', $this->thesis);

        $this->thesis->load(['authors', 'program', 'adviser']);
    }

    /**
     * Keywords split from the comma-separated column.
     *
     * @return list<string>
     */
    #[Computed]
    public function keywords(): array
    {
        return str((string) $this->thesis->keywords)
            ->explode(',')
            ->map(fn (string $keyword): string => trim($keyword))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function render(): View
    {
        return $this->view()->title($this->thesis->title);
    }
};
?>

<article class="mx-auto flex max-w-3xl flex-col gap-10 px-6 py-12 sm:py-16">
    <a href="{{ route('browse') }}" class="inline-flex w-fit items-center gap-1.5 rounded-sm text-sm text-neutral-500 transition-colors hover:text-accent-content" wire:navigate>
        <flux:icon.arrow-left variant="micro" />
        {{ __('Back to browse') }}
    </a>

    <header class="flex flex-col gap-4">
        <h1 class="text-2xl leading-tight font-medium tracking-tight text-balance sm:text-3xl">{{ $thesis->title }}</h1>

        @if ($thesis->authors->isNotEmpty())
            <ol class="flex flex-wrap gap-x-1 text-base text-neutral-700" aria-label="{{ __('Authors') }}">
                @foreach ($thesis->authors as $author)
                    <li wire:key="author-{{ $author->id }}">{{ $author->name }}@unless ($loop->last),@endunless</li>
                @endforeach
            </ol>
        @endif
    </header>

    <dl class="grid gap-6 border-y border-neutral-200 py-6 text-sm sm:grid-cols-3">
        <div class="flex flex-col gap-1">
            <dt class="text-neutral-500">{{ __('Program') }}</dt>
            <dd>{{ $thesis->program->name }}</dd>
        </div>
        <div class="flex flex-col gap-1">
            <dt class="text-neutral-500">{{ __('Year') }}</dt>
            <dd>{{ $thesis->year }}</dd>
        </div>
        <div class="flex flex-col gap-1">
            <dt class="text-neutral-500">{{ __('Adviser') }}</dt>
            <dd>{{ $thesis->adviser?->name ?? __('Not specified') }}</dd>
        </div>
    </dl>

    @if ($this->keywords !== [])
        <ul class="flex flex-wrap gap-2" aria-label="{{ __('Keywords') }}">
            @foreach ($this->keywords as $keyword)
                <li wire:key="keyword-{{ $loop->index }}" class="rounded-full border border-neutral-200 px-2.5 py-0.5 text-xs text-neutral-600">
                    {{ $keyword }}
                </li>
            @endforeach
        </ul>
    @endif

    <section aria-labelledby="abstract-heading" class="flex flex-col gap-3">
        <h2 id="abstract-heading" class="text-sm font-medium tracking-wide text-neutral-500 uppercase">{{ __('Abstract') }}</h2>
        <div class="text-base leading-relaxed whitespace-pre-line text-neutral-800">{{ trim($thesis->abstract) }}</div>
    </section>

    <div class="border-t border-neutral-200 pt-8">
        @auth
            @can('viewPdf', $thesis)
                <flux:button variant="primary" icon="document-text" :href="route('theses.pdf', $thesis)" target="_blank">
                    {{ __('View Full PDF') }}
                </flux:button>
            @endcan
        @else
            {{-- Linking to the protected route sends guests to log in, then straight to the PDF. --}}
            <flux:button icon="lock-closed" :href="route('theses.pdf', $thesis)">
                {{ __('Log in to view the full thesis') }}
            </flux:button>
        @endauth
    </div>
</article>
