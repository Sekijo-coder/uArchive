<x-layouts::public :title="$title ?? null">
    <div class="flex justify-center px-6 py-16 sm:py-20">
        <div class="flex w-full max-w-sm flex-col gap-8">
            <x-brand-mark class="self-center" />

            <div class="flex flex-col gap-6">
                {{ $slot }}
            </div>
        </div>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist
</x-layouts::public>
