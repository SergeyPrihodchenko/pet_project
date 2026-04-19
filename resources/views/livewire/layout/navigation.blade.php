<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-gray-900/80 backdrop-blur-md border-b border-gray-800 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="/" wire:navigate class="flex items-center gap-2 group">
                        <div class="w-8 h-8 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg flex items-center justify-center shadow-lg transition-transform group-hover:scale-105">
                            <span class="text-white font-bold text-lg">A</span>
                        </div>
                        <span class="font-bold text-white text-lg hidden sm:inline">AutoPartner</span>
                    </a>
                </div>

                <!-- Navigation Links Desktop -->
                <div class="hidden md:flex items-center space-x-1">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Главная') }}
                    </x-nav-link>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" wire:navigate>
                                {{ __('Админ панель') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')" wire:navigate>
                                {{ __('Пользователи') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.offers')" :active="request()->routeIs('admin.offers')" wire:navigate>
                                {{ __('Офферы') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.channels')" :active="request()->routeIs('admin.channels')" wire:navigate>
                                {{ __('Каналы') }}
                            </x-nav-link>
                        @endif
                        
                        @if(auth()->user()->isOwner())
                            <x-nav-link :href="route('owner.offers.index')" :active="request()->routeIs('owner.offers.*')" wire:navigate>
                                {{ __('Мои офферы') }}
                            </x-nav-link>
                            <x-nav-link :href="route('owner.offers.create')" :active="request()->routeIs('owner.offers.create')" wire:navigate>
                                {{ __('Создать оффер') }}
                            </x-nav-link>
                        @endif
                        
                        @if(auth()->user()->isDeveloper())
                            <x-nav-link :href="route('developer.offers.index')" :active="request()->routeIs('developer.offers.*')" wire:navigate>
                                {{ __('Доступные офферы') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown Desktop -->
            <div class="hidden md:flex md:items-center md:ms-6">
                @auth
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" 
                                class="flex items-center gap-2 px-3 py-2 bg-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-700 hover:border-[#FF2D20]/50 transition-all duration-300">
                            <div class="w-6 h-6 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-full flex items-center justify-center">
                                <span class="text-white text-xs font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <span class="text-white text-sm font-medium hidden lg:inline">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div x-show="dropdownOpen" 
                             @click.away="dropdownOpen = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute right-0 mt-2 w-56 bg-gray-800/95 backdrop-blur-sm rounded-xl border border-gray-700 shadow-2xl z-50">
                            <div class="py-2">
                                <div class="px-4 py-3 border-b border-gray-700">
                                    <p class="text-white text-sm font-medium">{{ auth()->user()->name }}</p>
                                    <p class="text-gray-400 text-xs mt-1">{{ auth()->user()->email }}</p>
                                    <span class="inline-block mt-2 px-2 py-0.5 bg-gradient-to-r from-[#FF2D20]/20 to-[#FF6B2C]/20 rounded-full text-xs text-[#FF6B2C]">
                                        {{ auth()->user()->getRoleDisplayName() ?? auth()->user()->state }}
                                    </span>
                                </div>
                                
                                <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-3 px-4 py-2.5 text-gray-300 hover:text-white hover:bg-[#FF2D20]/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Профиль
                                </a>
                                
                                <div class="border-t border-gray-700 my-2"></div>
                                
                                <button wire:click="logout" class="flex items-center gap-3 w-full px-4 py-2.5 text-red-400 hover:text-red-300 hover:bg-red-500/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Выйти
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-gray-300 hover:text-white transition-colors text-sm font-medium">
                            Вход
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg text-sm font-semibold hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300">
                            Регистрация
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger Menu Button (Mobile) -->
            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-lg bg-gray-800/50 border border-gray-700 hover:border-[#FF2D20]/50 transition-colors">
                    <svg class="h-6 w-6 text-gray-300" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden">
        <div class="pt-4 pb-3 space-y-1">
            @auth
                <!-- Mobile User Info -->
                <div class="flex items-center gap-3 px-4 py-3 mb-3 bg-gray-800/30 rounded-xl mx-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="text-white font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-gray-400 text-xs">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                
                <!-- Mobile Navigation Links -->
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Главная') }}
                </x-responsive-nav-link>
                
                @if(auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" wire:navigate>
                        {{ __('Админ панель') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')" wire:navigate>
                        {{ __('Пользователи') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.offers')" :active="request()->routeIs('admin.offers')" wire:navigate>
                        {{ __('Офферы') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.channels')" :active="request()->routeIs('admin.channels')" wire:navigate>
                        {{ __('Каналы') }}
                    </x-responsive-nav-link>
                @endif
                
                @if(auth()->user()->isOwner())
                    <x-responsive-nav-link :href="route('owner.offers.index')" :active="request()->routeIs('owner.offers.*')" wire:navigate>
                        {{ __('Мои офферы') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('owner.offers.create')" :active="request()->routeIs('owner.offers.create')" wire:navigate>
                        {{ __('Создать оффер') }}
                    </x-responsive-nav-link>
                @endif
                
                @if(auth()->user()->isDeveloper())
                    <x-responsive-nav-link :href="route('developer.offers.index')" :active="request()->routeIs('developer.offers.*')" wire:navigate>
                        {{ __('Доступные офферы') }}
                    </x-responsive-nav-link>
                @endif
                
                <div class="border-t border-gray-800 my-3 pt-3">
                    <a href="{{ route('profile') }}" wire:navigate class="block px-4 py-2 text-gray-300 hover:text-white hover:bg-gray-800/50 rounded-lg transition-colors">
                        {{ __('Профиль') }}
                    </a>
                    
                    <button wire:click="logout" class="block w-full text-left px-4 py-2 text-red-400 hover:text-red-300 hover:bg-red-500/20 rounded-lg transition-colors">
                        {{ __('Выйти') }}
                    </button>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-gray-300 hover:text-white hover:bg-gray-800/50 rounded-lg transition-colors">
                        Вход
                    </a>
                    <a href="{{ route('register') }}" class="block px-4 py-2 text-center bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg font-semibold">
                        Регистрация
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>