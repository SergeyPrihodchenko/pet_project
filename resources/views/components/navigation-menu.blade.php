{{-- resources/views/components/navigation-menu.blade.php --}}
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                                {{ __('Админ панель') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                                {{ __('Пользователи') }}
                            </x-nav-link>
                        @endif
                        
                        @if(auth()->user()->isOwner())
                            <x-nav-link :href="route('owner.offers.index')" :active="request()->routeIs('owner.offers.*')">
                                {{ __('Мои офферы') }}
                            </x-nav-link>
                        @endif
                        
                        @if(auth()->user()->isDeveloper())
                            <x-nav-link :href="route('developer.offers.index')" :active="request()->routeIs('developer.offers.*')">
                                {{ __('Доступные офферы') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>