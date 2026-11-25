<?php

use App\Models\Adviser;
use App\Models\Program;
use App\Models\Thesis;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::public')] #[Title('Browse theses')] class extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    /** Program code, e.g. BSCS. */
    #[Url(except: '')]
    public string $program = '';

    #[Url(except: '')]
    public string $year = '';

    /** Adviser id. */
    #[Url(except: '')]
    public string $adviser = '';

    /**
     * Go back to the first page whenever the search or a filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'program', 'year', 'adviser'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'program', 'year', 'adviser');
        $this->resetPage();
    }

    #[Computed]
    public function hasActiveFilters(): bool
    {
        return trim($this->search) !== '' || $this->program !== '' || $this->year !== '' || $this->adviser !== '';
    }

    /**
     * @return LengthAwarePaginator<int, Thesis>
     */
    #[Computed]
    public function theses(): LengthAwarePaginator
    {
        return Thesis::approved()
            ->with(['authors', 'program', 'adviser'])
            ->search($this->search)
            ->when($this->program !== '', fn (Builder $query) => $query->whereRelation('program', 'code', $this->program))
            ->when($this->year !== '', fn (Builder $query) => $query->where('year', (int) $this->year))
            ->when($this->adviser !== '', fn (Builder $query) => $query->where('adviser_id', (int) $this->adviser))
            ->orderByDesc('year')
            ->orderBy('title')
            ->paginate(10);
    }

    /**
     * @return Collection<int, Program>
     */
    #[Computed]
    public function programs(): Collection
    {
        return Program::orderBy('code')->get(['id', 'code', 'name']);
    }

    /**
     * Years that have at least one approved thesis, newest first.
     *
     * @return SupportCollection<int, int>
     */
    #[Computed]
    public function years(): SupportCollection
    {
        return Thesis::approved()->distinct()->orderByDesc('year')->pluck('year');
    }

    /**
     * Advisers with at least one approved thesis.
     *
     * @return Collection<int, Adviser>
     */
    #[Computed]
    public function advisers(): Collection
    {
        return Adviser::whereHas('theses', fn (Builder $query) => $query->approved())
            ->orderBy('name')
            ->get(['id', 'name']);
    }
};
?>

<div class="mx-auto flex max-w-3xl flex-col gap-10 px-6 py-12 sm:py-16">
    <header class="flex flex-col gap-2">
        <h1 class="text-2xl font-medium tracking-tight sm:text-3xl">{{ __('Browse theses') }}</h1>
        <p class="text-sm text-neutral-600">
            {{ __('Search approved theses by title, abstract or keyword, and narrow the results with filters.') }}
        </p>
    </header>

    <section aria-label="{{ __('Search and filters') }}" class="flex flex-col gap-3">
        <flux:input
            wire:model.live.debounce.400ms="search"
            type="search"
            icon="magnifying-glass"
            :placeholder="__('Search theses')"
            :aria-label="__('Search theses')"
        />

        <div class="grid gap-3 sm:grid-cols-3">
            <flux:select wire:model.live="program" :aria-label="__('Program')">
                <flux:select.option value="">{{ __('All programs') }}</flux:select.option>
                @foreach ($this->programs as $programOption)
                    <flux:select.option wire:key="program-{{ $programOption->id }}" :value="$programOption->code">
                        {{ $programOption->code }} &mdash; {{ $programOption->name }}
                    </flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="year" :aria-label="__('Year')">
                <flux:select.option value="">{{ __('All years') }}</flux:select.option>
                @foreach ($this->years as $yearOption)
                    <flux:select.option wire:key="year-{{ $yearOption }}" :value="$yearOption">{{ $yearOption }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="adviser" :aria-label="__('Adviser')">
                <flux:select.option value="">{{ __('All advisers') }}</flux:select.option>
                @foreach ($this->advisers as $adviserOption)
                    <flux:select.option wire:key="adviser-{{ $adviserOption->id }}" :value="$adviserOption->id">{{ $adviserOption->name }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </section>

    <section aria-live="polite" class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-4 text-sm text-neutral-500">
            <p>{{ trans_choice(':count result|:count results', $this->theses->total(), ['count' => Number::format($this->theses->total())]) }}</p>

            @if ($this->hasActiveFilters)
                <button type="button" wire:click="clearFilters" class="cursor-pointer rounded-sm text-accent-content hover:underline">
                    {{ __('Clear filters') }}
                </button>
            @endif
        </div>

        <div wire:loading.class="opacity-50" class="transition-opacity">
            @if ($this->theses->isEmpty())
                <div class="flex flex-col items-center gap-2 rounded-lg border border-dashed border-neutral-200 px-6 py-16 text-center">
                    <flux:icon.document-magnifying-glass class="size-8 text-neutral-300" />
                    <p class="font-medium">{{ __('No theses found') }}</p>
                    <p class="max-w-sm text-sm text-neutral-500">
                        {{ $this->hasActiveFilters
                            ? __('Try different keywords or remove some filters.')
                            : __('No theses have been archived yet.') }}
                    </p>
                </div>
            @else
                <ul class="divide-y divide-neutral-200 border-t border-neutral-200">
                    @foreach ($this->theses as $thesis)
                        <li wire:key="thesis-{{ $thesis->id }}">
                            <x-thesis-card :thesis="$thesis" detailed class="py-6" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if ($this->theses->hasPages())
            <flux:pagination :paginator="$this->theses" />
        @endif
    </section>
</div>
