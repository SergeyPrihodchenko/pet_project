<nav class="flex items-center gap-2 sm:gap-4">
    @auth
        <!-- Для авторизованных пользователей -->
        <div class="relative group">
            <button class="flex items-center gap-2 px-3 sm:px-4 py-2 bg-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-700 hover:border-[#FF2D20]/50 transition-all duration-300">
                <div class="w-6 h-6 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-full flex items-center justify-center">
                    <span class="text-white text-xs font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                </div>
                <span class="text-white text-sm font-medium hidden sm:inline">{{ auth()->user()->name }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            
            <!-- Выпадающее меню -->
            <div class="absolute right-0 mt-2 w-48 bg-gray-800/95 backdrop-blur-sm rounded-xl border border-gray-700 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <div class="py-2">
                    <div class="px-4 py-2 border-b border-gray-700">
                        <p class="text-white text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-gray-400 text-xs">{{ auth()->user()->email }}</p>
                    </div>
                    
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-gray-300 hover:text-white hover:bg-[#FF2D20]/20 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Панель управления
                    </a>
                    
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-gray-300 hover:text-white hover:bg-[#FF2D20]/20 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Админ панель
                        </a>
                    @endif
                    
                    @if(auth()->user()->isOwner())
                        <a href="{{ route('owner.offers.index') }}" class="flex items-center gap-3 px-4 py-2 text-gray-300 hover:text-white hover:bg-[#FF2D20]/20 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Мои офферы
                        </a>
                    @endif
                    
                    @if(auth()->user()->isDeveloper())
                        <a href="{{ route('developer.offers.index') }}" class="flex items-center gap-3 px-4 py-2 text-gray-300 hover:text-white hover:bg-[#FF2D20]/20 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.66 0 3-4 3-9s-1.34-9-3-9m0 18c-1.66 0-3-4-3-9s1.34-9 3-9"></path>
                            </svg>
                            Доступные офферы
                        </a>
                    @endif
                    
                    <div class="border-t border-gray-700 my-2"></div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 w-full px-4 py-2 text-red-400 hover:text-red-300 hover:bg-red-500/20 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Выйти
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <!-- Для неавторизованных пользователей -->
        <a href="{{ route('login') }}" 
           class="px-4 sm:px-6 py-2 text-gray-300 hover:text-white transition-colors text-sm font-medium">
            Вход
        </a>

        @if (Route::has('register'))
            <a href="{{ route('register') }}" 
               class="px-4 sm:px-6 py-2 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg text-sm font-semibold hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-105">
                Регистрация
            </a>
        @endif
    @endauth
</nav>