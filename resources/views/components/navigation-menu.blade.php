{{-- resources/views/components/navigation-menu.blade.php --}}
<nav class="bg-gray-900/80 backdrop-blur-md border-b border-gray-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Левая часть: Logo и основные ссылки -->
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="/" class="flex items-center gap-2 group">
                        <div class="w-8 h-8 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg flex items-center justify-center shadow-lg transition-transform group-hover:scale-105">
                            <span class="text-white font-bold text-lg">A</span>
                        </div>
                        <span class="font-bold text-white text-lg hidden sm:inline">AutoPartner</span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center space-x-1">
                    @auth
                        <!-- Dashboard link for all authenticated users -->
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-300 hover:text-white">
                            {{ __('Главная') }}
                        </x-nav-link>
                        
                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" class="text-gray-300 hover:text-white">
                                {{ __('Админ панель') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')" class="text-gray-300 hover:text-white">
                                {{ __('Пользователи') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.offers')" :active="request()->routeIs('admin.offers')" class="text-gray-300 hover:text-white">
                                {{ __('Офферы') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.channels')" :active="request()->routeIs('admin.channels')" class="text-gray-300 hover:text-white">
                                {{ __('Каналы') }}
                            </x-nav-link>
                        @endif
                        
                        @if(auth()->user()->isOwner())
                            <x-nav-link :href="route('owner.offers.index')" :active="request()->routeIs('owner.offers.*')" class="text-gray-300 hover:text-white">
                                {{ __('Мои офферы') }}
                            </x-nav-link>
                            <x-nav-link :href="route('owner.offers.create')" :active="request()->routeIs('owner.offers.create')" class="text-gray-300 hover:text-white">
                                {{ __('Создать оффер') }}
                            </x-nav-link>
                        @endif
                        
                        @if(auth()->user()->isDeveloper())
                            <x-nav-link :href="route('developer.offers.index')" :active="request()->routeIs('developer.offers.*')" class="text-gray-300 hover:text-white">
                                {{ __('Доступные офферы') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Правая часть: Профиль и мобильное меню -->
            <div class="flex items-center gap-4">
                @auth
                    <!-- Desktop Profile Dropdown -->
                    <div class="hidden md:block relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="flex items-center gap-2 px-3 py-2 bg-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-700 hover:border-[#FF2D20]/50 transition-all duration-300">
                            <div class="w-6 h-6 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-full flex items-center justify-center">
                                <span class="text-white text-xs font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <span class="text-white text-sm font-medium hidden lg:inline">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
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
                                
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-gray-300 hover:text-white hover:bg-[#FF2D20]/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                    Панель управления
                                </a>
                                
                                <div class="border-t border-gray-700 my-2"></div>
                                
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-red-400 hover:text-red-300 hover:bg-red-500/20 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Выйти
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            class="md:hidden p-2 rounded-lg bg-gray-800/50 border border-gray-700 hover:border-[#FF2D20]/50 transition-colors">
                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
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
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden py-4 border-t border-gray-800">
            @auth
                <!-- Mobile user info -->
                <div class="flex items-center gap-3 px-4 py-3 mb-3 bg-gray-800/30 rounded-xl">
                    <div class="w-10 h-10 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="text-white font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-gray-400 text-xs">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                
                <!-- Mobile navigation links -->
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Главная') }}
                    </x-responsive-nav-link>
                    
                    @if(auth()->user()->isAdmin())
                        <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            {{ __('Админ панель') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                            {{ __('Пользователи') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('admin.offers')" :active="request()->routeIs('admin.offers')">
                            {{ __('Офферы') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('admin.channels')" :active="request()->routeIs('admin.channels')">
                            {{ __('Каналы') }}
                        </x-responsive-nav-link>
                    @endif
                    
                    @if(auth()->user()->isOwner())
                        <x-responsive-nav-link :href="route('owner.offers.index')" :active="request()->routeIs('owner.offers.*')">
                            {{ __('Мои офферы') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('owner.offers.create')" :active="request()->routeIs('owner.offers.create')">
                            {{ __('Создать оффер') }}
                        </x-responsive-nav-link>
                    @endif
                    
                    @if(auth()->user()->isDeveloper())
                        <x-responsive-nav-link :href="route('developer.offers.index')" :active="request()->routeIs('developer.offers.*')">
                            {{ __('Доступные офферы') }}
                        </x-responsive-nav-link>
                    @endif
                    
                    <div class="border-t border-gray-800 my-3 pt-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-red-400 hover:text-red-300 hover:bg-red-500/20 rounded-lg transition-colors">
                                {{ __('Выйти') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('navigation', () => ({
            mobileMenuOpen: false
        }))
    })
</script>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>