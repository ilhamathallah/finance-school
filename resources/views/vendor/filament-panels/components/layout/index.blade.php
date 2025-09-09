@php
    use Filament\Support\Enums\MaxWidth;

    $navigation = filament()->getNavigation();
    $livewire ??= null;
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="fi-layout flex min-h-screen w-full flex-row-reverse overflow-x-clip">
        <div @if (filament()->isSidebarCollapsibleOnDesktop()) x-data="{}"
                x-bind:class="{ 'fi-main-ctn-sidebar-open': $store.sidebar.isOpen }"
                x-bind:style="'display: flex; opacity:1;'"
            @elseif (filament()->isSidebarFullyCollapsibleOnDesktop())
                x-data="{}"
                x-bind:class="{ 'fi-main-ctn-sidebar-open': $store.sidebar.isOpen }"
                x-bind:style="'display: flex; opacity:1;'"
            @elseif (
                !(filament()->isSidebarCollapsibleOnDesktop() ||
                    filament()->isSidebarFullyCollapsibleOnDesktop() ||
                    filament()->hasTopNavigation() ||
                    !filament()->hasNavigation()
                ))
                x-data="{}"
                x-bind:style="'display: flex; opacity:1;'" @endif
            @class([
                'fi-main-ctn w-screen flex-1 flex-col',
                'h-full opacity-0 transition-all' =>
                    filament()->isSidebarCollapsibleOnDesktop() ||
                    filament()->isSidebarFullyCollapsibleOnDesktop(),
                'opacity-0' => !(
                    filament()->isSidebarCollapsibleOnDesktop() ||
                    filament()->isSidebarFullyCollapsibleOnDesktop() ||
                    filament()->hasTopNavigation() ||
                    !filament()->hasNavigation()
                ),
                'flex' => filament()->hasTopNavigation() || !filament()->hasNavigation(),
            ])>

            {{-- 🔥 Navbar Full Width, Fixed --}}
            <div class="fixed top-0 left-0 right-0 z-50 bg-white shadow w-full">
                <div class="px-6 py-3 flex items-center justify-between">
                    {{-- Kiri: Logo & Nama Aplikasi --}}
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-9 rounded-full">
                        <span class="font-extrabold text-lg tracking-wide">MISADAQU</span>
                        <span class="text-sm text-gray-600">Admin Sekolah</span>
                    </div>

                    {{-- Kanan: Profil User --}}
                    <div class="flex items-center space-x-4">
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center focus:outline-none">
                                <img src="{{ auth()->user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                                    class="h-9 w-9 rounded-full border" alt="Profile">
                            </button>

                            {{-- Dropdown --}}
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg py-1">
                                <p class="px-4 py-2 text-sm text-gray-600 border-b">
                                    {{ auth()->user()->name }}
                                </p>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Biar konten nggak ketiban navbar --}}
            <main class="pt-20">
                {{-- Konten di sini --}}
            </main>

            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::CONTENT_BEFORE, scopes: $livewire?->getRenderHookScopes()) }}

            <main @class([
                'fi-main mx-auto h-full w-full px-4 md:px-6 lg:px-8',
                match (
                    ($maxContentWidth ??=
                        filament()->getMaxContentWidth() ?? MaxWidth::SevenExtraLarge)
                ) {
                    MaxWidth::ExtraSmall, 'xs' => 'max-w-xs',
                    MaxWidth::Small, 'sm' => 'max-w-sm',
                    MaxWidth::Medium, 'md' => 'max-w-md',
                    MaxWidth::Large, 'lg' => 'max-w-lg',
                    MaxWidth::ExtraLarge, 'xl' => 'max-w-xl',
                    MaxWidth::TwoExtraLarge, '2xl' => 'max-w-2xl',
                    MaxWidth::ThreeExtraLarge, '3xl' => 'max-w-3xl',
                    MaxWidth::FourExtraLarge, '4xl' => 'max-w-4xl',
                    MaxWidth::FiveExtraLarge, '5xl' => 'max-w-5xl',
                    MaxWidth::SixExtraLarge, '6xl' => 'max-w-6xl',
                    MaxWidth::SevenExtraLarge, '7xl' => 'max-w-7xl',
                    MaxWidth::Full, 'full' => 'max-w-full',
                    MaxWidth::MinContent, 'min' => 'max-w-min',
                    MaxWidth::MaxContent, 'max' => 'max-w-max',
                    MaxWidth::FitContent, 'fit' => 'max-w-fit',
                    MaxWidth::Prose, 'prose' => 'max-w-prose',
                    MaxWidth::ScreenSmall, 'screen-sm' => 'max-w-screen-sm',
                    MaxWidth::ScreenMedium, 'screen-md' => 'max-w-screen-md',
                    MaxWidth::ScreenLarge, 'screen-lg' => 'max-w-screen-lg',
                    MaxWidth::ScreenExtraLarge, 'screen-xl' => 'max-w-screen-xl',
                    MaxWidth::ScreenTwoExtraLarge, 'screen-2xl' => 'max-w-screen-2xl',
                    default => $maxContentWidth,
                },
            ])>
                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::CONTENT_START, scopes: $livewire?->getRenderHookScopes()) }}

                {{ $slot }}

                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::CONTENT_END, scopes: $livewire?->getRenderHookScopes()) }}
            </main>

            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::CONTENT_AFTER, scopes: $livewire?->getRenderHookScopes()) }}

            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::FOOTER, scopes: $livewire?->getRenderHookScopes()) }}
        </div>

        @if (filament()->hasNavigation())
            <div x-cloak x-data="{}" x-on:click="$store.sidebar.close()" x-show="$store.sidebar.isOpen"
                x-transition.opacity.300ms
                class="fi-sidebar-close-overlay fixed inset-0 z-30 bg-gray-950/50 transition duration-500 dark:bg-gray-950/75 lg:hidden">
            </div>

            <x-filament-panels::sidebar :navigation="$navigation" class="fi-main-sidebar" />

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    setTimeout(() => {
                        let activeSidebarItem = document.querySelector(
                            '.fi-main-sidebar .fi-sidebar-item.fi-active',
                        )

                        if (!activeSidebarItem || activeSidebarItem.offsetParent === null) {
                            activeSidebarItem = document.querySelector(
                                '.fi-main-sidebar .fi-sidebar-group.fi-active',
                            )
                        }

                        if (!activeSidebarItem || activeSidebarItem.offsetParent === null) {
                            return
                        }

                        const sidebarWrapper = document.querySelector(
                            '.fi-main-sidebar .fi-sidebar-nav',
                        )

                        if (!sidebarWrapper) {
                            return
                        }

                        sidebarWrapper.scrollTo(
                            0,
                            activeSidebarItem.offsetTop - window.innerHeight / 2,
                        )
                    }, 10)
                })
            </script>
        @endif
    </div>
</x-filament-panels::layout.base>
