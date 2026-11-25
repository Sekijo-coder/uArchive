<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-screen flex-col bg-white text-neutral-900 antialiased">
        @php
            $navLinks = [
                ['label' => __('Home'), 'route' => 'home', 'active' => request()->routeIs('home')],
                ['label' => __('Browse'), 'route' => 'browse', 'active' => request()->routeIs('browse', 'theses.show')],
            ];
            $pillClasses = 'inline-flex h-11 items-center justify-center rounded-full border-2 border-primary-800 px-6 text-[15px] font-semibold transition-colors';
        @endphp

        <header class="border-b border-neutral-200 bg-white">
            <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-6 px-6 md:grid md:grid-cols-[1fr_auto_1fr] lg:px-8">
                <a href="{{ route('home') }}" class="flex w-fit rounded-md" wire:navigate>
                    <x-brand-mark />
                </a>

                <nav aria-label="{{ __('Main') }}" class="hidden items-center gap-10 md:flex">
                    @foreach ($navLinks as $link)
                        <a
                            href="{{ route($link['route']) }}"
                            @class([
                                'rounded-sm text-[15px] font-medium transition-colors',
                                'text-neutral-900' => $link['active'],
                                'text-neutral-500 hover:text-neutral-900' => ! $link['active'],
                            ])
                            @if ($link['active']) aria-current="page" @endif
                            wire:navigate
                        >{{ $link['label'] }}</a>
                    @endforeach
                </nav>

                <div class="hidden items-center gap-3 justify-self-end md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="{{ $pillClasses }} bg-primary-800 text-white hover:border-primary-900 hover:bg-primary-900" wire:navigate>
                            {{ __('Dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="{{ $pillClasses }} text-primary-800 hover:bg-primary-50" wire:navigate>
                            {{ __('Log in') }}
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="{{ $pillClasses }} bg-primary-800 text-white hover:border-primary-900 hover:bg-primary-900" wire:navigate>
                                {{ __('Register') }}
                            </a>
                        @endif
                    @endauth
                </div>

                <flux:dropdown position="bottom" align="end" class="md:hidden">
                    <flux:button variant="ghost" icon="bars-2" :aria-label="__('Open menu')" />

                    <flux:navmenu>
                        <flux:navmenu.item icon="home" :href="route('home')" wire:navigate>
                            {{ __('Home') }}
                        </flux:navmenu.item>
                        <flux:navmenu.item icon="magnifying-glass" :href="route('browse')" wire:navigate>
                            {{ __('Browse') }}
                        </flux:navmenu.item>
                        @auth
                            <flux:navmenu.item icon="squares-2x2" :href="route('dashboard')" wire:navigate>
                                {{ __('Dashboard') }}
                            </flux:navmenu.item>
                        @else
                            <flux:navmenu.item icon="arrow-right-end-on-rectangle" :href="route('login')" wire:navigate>
                                {{ __('Log in') }}
                            </flux:navmenu.item>
                            @if (Route::has('register'))
                                <flux:navmenu.item icon="user-plus" :href="route('register')" wire:navigate>
                                    {{ __('Register') }}
                                </flux:navmenu.item>
                            @endif
                        @endauth
                    </flux:navmenu>
                </flux:dropdown>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="border-t border-neutral-200">
            <div class="mx-auto flex max-w-5xl flex-col items-center gap-6 px-6 py-12 text-center">
                <div class="flex items-center justify-center gap-8 sm:gap-12">
                    <img
                        src="{{ asset('images/ue.png') }}"
                        alt="{{ __('University of the East seal') }}"
                        width="256"
                        height="256"
                        loading="lazy"
                        class="size-12 object-contain sm:size-14"
                    />
                    <x-app-logo-icon loading="lazy" class="size-12 sm:size-14" />
                    <img
                        src="{{ asset('images/rnd.png') }}"
                        alt="{{ __('CCSS Research and Development Unit seal') }}"
                        width="256"
                        height="256"
                        loading="lazy"
                        class="size-12 object-contain sm:size-14"
                    />
                </div>

                <div class="flex flex-col gap-1 text-xs leading-relaxed text-neutral-500">
                    <p>{{ __('University of the East, College of Computer Studies and Systems') }}</p>
                    <p>{{ __('Developed by the CCSS Research and Development Unit') }}</p>
                </div>
            </div>
        </footer>

        @fluxScripts
    </body>
</html>
