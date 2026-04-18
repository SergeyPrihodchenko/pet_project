{{-- resources/views/developer/offers/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $offer->company_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="space-y-6">
                        <!-- Информация об оффере -->
                        <div>
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">Информация об оффере</h3>
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                    Активен
                                </span>
                            </div>
                            
                            <div class="border-t pt-4 space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Компания</label>
                                        <p class="text-gray-900 font-medium">{{ $offer->company_name }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Гео</label>
                                        <p class="text-gray-900">{{ $offer->geo }}</p>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Канал трафика</label>
                                    <p class="text-gray-900">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $offer->channel->name }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Рекламодатель</label>
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-600">
                                                {{ substr($offer->owner->name ?? 'N/A', 0, 1) }}
                                            </span>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $offer->owner->name ?? 'Не указан' }}</p>
                                            <p class="text-xs text-gray-500">{{ $offer->owner->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Описание</label>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-gray-700 whitespace-pre-wrap">{{ $offer->description }}</p>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Ссылка на оффер</label>
                                    <div class="flex items-center">
                                        <code class="flex-1 bg-gray-100 p-2 rounded text-sm text-gray-700 break-all">
                                            {{ $offer->url }}
                                        </code>
                                        <button onclick="copyToClipboard('{{ $offer->url }}')" 
                                                class="ml-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-3 rounded text-sm transition-colors">
                                            Копировать
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Создан</label>
                                        <p class="text-sm text-gray-900">{{ $offer->created_at->format('d.m.Y H:i:s') }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500 mb-1">Обновлен</label>
                                        <p class="text-sm text-gray-900">{{ $offer->updated_at->format('d.m.Y H:i:s') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Действия -->
                        <div class="flex justify-between items-center pt-6 border-t">
                            <a href="{{ route('developer.offers.index') }}" 
                               class="inline-flex items-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Назад к списку
                            </a>
                            
                            <a href="{{ $offer->url }}" target="_blank" 
                               class="inline-flex items-center bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition-colors">
                                Перейти к офферу
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Ссылка скопирована в буфер обмена!');
            }, function(err) {
                console.error('Ошибка копирования: ', err);
            });
        }
    </script>
</x-app-layout>