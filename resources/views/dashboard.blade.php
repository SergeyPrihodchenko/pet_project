{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Панель управления') }}
            </h2>
            <div class="text-sm text-gray-600">
                {{ now()->format('d.m.Y H:i') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Приветствие -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-indigo-600 font-bold text-xl">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">
                                Добро пожаловать, {{ auth()->user()->name }}!
                            </h3>
                            <p class="text-sm text-gray-500">
                                Роль: 
                                <span class="font-semibold 
                                    @if(auth()->user()->isAdmin()) text-red-600
                                    @elseif(auth()->user()->isOwner()) text-blue-600
                                    @elseif(auth()->user()->isDeveloper()) text-green-600
                                    @else text-gray-600
                                    @endif">
                                    {{ auth()->user()->getRoleDisplayName() ?? auth()->user()->state }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Сообщения об ошибках -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Предупреждения о неактивных профилях -->
            @if(auth()->user()->isOwner() && !auth()->user()->owner)
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                    ⚠️ Ваш профиль рекламодателя еще не активирован. 
                    Пожалуйста, обратитесь к администратору или заполните профиль.
                </div>
            @endif

            @if(auth()->user()->isDeveloper() && !auth()->user()->developer)
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                    ⚠️ Ваш профиль веб-мастера еще не активирован. 
                    Пожалуйста, обратитесь к администратору или заполните профиль.
                </div>
            @endif

            <!-- Статистика для Администратора -->
            @if(auth()->user()->isAdmin())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Пользователи</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ $stats['users_count'] ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Офферы</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ $stats['offers_count'] ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Каналы</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ $stats['channels_count'] ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Рекламодатели</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ $stats['owners_count'] ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Быстрые действия для админа -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Быстрые действия</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="{{ route('admin.users') }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded text-center transition-colors">
                                👥 Управление пользователями
                            </a>
                            <a href="{{ route('admin.offers') }}" 
                               class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded text-center transition-colors">
                                📋 Все офферы
                            </a>
                            <a href="{{ route('admin.channels') }}" 
                               class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded text-center transition-colors">
                                📡 Управление каналами
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Последние офферы для админа -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Последние офферы</h3>
                            <a href="{{ route('admin.offers') }}" class="text-blue-500 hover:text-blue-700 text-sm">
                                Все офферы →
                            </a>
                        </div>
                        @if(isset($recentOffers) && $recentOffers->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Компания</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Канал</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Гео</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Создан</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($recentOffers as $offer)
                                        <tr>
                                            <td class="px-6 py-4">{{ $offer->company_name }}</td>
                                            <td class="px-6 py-4">{{ $offer->channel->name }}</td>
                                            <td class="px-6 py-4">{{ $offer->geo }}</td>
                                            <td class="px-6 py-4">{{ $offer->created_at->format('d.m.Y') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">Нет созданных офферов</p>
                        @endif
                    </div>
                </div>

            <!-- Статистика для Рекламодателя -->
            @elseif(auth()->user()->isOwner())
                @php
                    $owner = auth()->user()->owner;
                    $offersCount = $owner ? $owner->offers()->count() : 0;
                @endphp
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Мои офферы</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ $offersCount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Доступные каналы</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ \App\Models\Channel::count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Быстрые действия для рекламодателя -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Управление офферами</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('owner.offers.create') }}" 
                               class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded text-center transition-colors">
                                ➕ Создать новый оффер
                            </a>
                            <a href="{{ route('owner.offers.index') }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded text-center transition-colors">
                                📋 Мои офферы
                            </a>
                        </div>
                    </div>
                </div>

            <!-- Статистика для Веб-мастера -->
            @elseif(auth()->user()->isDeveloper())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Доступные офферы</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ \App\Models\Offer::count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Каналы трафика</h3>
                                    <p class="text-2xl font-bold text-gray-700">{{ \App\Models\Channel::count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Быстрые действия для веб-мастера -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Доступные действия</h3>
                        <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                            <a href="{{ route('developer.offers.index') }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded text-center transition-colors">
                                🔍 Просмотреть все офферы
                            </a>
                        </div>
                    </div>
                </div>

            <!-- Для обычного пользователя -->
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Добро пожаловать!</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Ваш аккаунт ожидает назначения роли. Пожалуйста, обратитесь к администратору.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>