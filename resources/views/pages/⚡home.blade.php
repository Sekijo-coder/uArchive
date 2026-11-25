<?php

use App\Models\Thesis;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::public')] #[Title('CCSS Thesis Archive')] class extends Component
{
    /**
     * The six most recently approved theses.
     *
     * @return Collection<int, Thesis>
     */
    #[Computed]
    public function recentTheses(): Collection
    {
        return Thesis::approved()
            ->with(['authors', 'program'])
            ->latest('reviewed_at')
            ->latest('id')
            ->limit(6)
            ->get();
    }
};
?>

<div class="mx-auto flex max-w-5xl flex-col gap-20 px-6 py-16 sm:py-24">
    <section class="flex flex-col items-center gap-8 text-center">
        <div class="flex flex-col items-center gap-4">
            <h1 class="text-3xl font-medium tracking-tight text-balance sm:text-5xl">
                {{ __('CCSS Thesis Archive') }}
            </h1>
            <p class="max-w-xl text-base text-pretty text-neutral-600 sm:text-lg">
                {{ __('Search and explore theses from the College of Computer Studies and Systems, University of the East.') }}
            </p>
        </div>

        <form action="{{ route('browse') }}" method="GET" role="search" class="flex w-full max-w-2xl flex-col gap-3 sm:flex-row">
            <label for="home-search" class="sr-only">{{ __('Search theses') }}</label>
            <div class="relative flex-1">
                <flux:icon.magnifying-glass class="pointer-events-none absolute start-4 top-1/2 size-5 -translate-y-1/2 text-neutral-400" />
                <input
                    id="home-search"
                    type="search"
                    name="q"
                    autocomplete="off"
                    placeholder="{{ __('Search theses by keyword') }}"
                    class="h-14 w-full rounded-lg border border-neutral-200 bg-white ps-12 pe-4 text-base text-neutral-900 placeholder:text-neutral-400 focus:border-accent-content focus:ring-2 focus:ring-accent-content/30 focus:outline-hidden"
                />
            </div>
            <flux:button type="submit" variant="primary" class="h-14! px-6!">
                {{ __('Search') }}
            </flux:button>
        </form>
    </section>

    <section aria-labelledby="recent-heading" class="flex flex-col gap-6">
        <div class="flex items-baseline justify-between gap-4">
            <h2 id="recent-heading" class="text-lg font-medium">{{ __('Recently Archived') }}</h2>
            <a href="{{ route('browse') }}" class="rounded-sm text-sm text-accent-content hover:underline" wire:navigate>
                {{ __('View all') }}
            </a>
        </div>

        @if ($this->recentTheses->isEmpty())
            <p class="rounded-lg border border-dashed border-neutral-200 px-6 py-12 text-center text-sm text-neutral-500">
                {{ __('No theses have been archived yet.') }}
            </p>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($this->recentTheses as $thesis)
                    <x-thesis-card
                        wire:key="recent-{{ $thesis->id }}"
                        :thesis="$thesis"
                        class="rounded-lg border border-neutral-200 p-5 transition-colors hover:border-neutral-300"
                    />
                @endforeach
            </div>
        @endif
    </section>
</div>
