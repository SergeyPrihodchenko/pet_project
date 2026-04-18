{{-- resources/views/owner/offers/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Мои офферы') }}
            </h2>
            <a href="{{ route('owner.offers.create') }}" 
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Создать оффер
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Компания</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Гео</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Канал</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">URL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($offers as $offer)
                            <tr>
                                <td class="px-6 py-4">{{ $offer->company_name }}</td>
                                <td class="px-6 py-4">{{ $offer->geo }}</td>
                                <td class="px-6 py-4">{{ $offer->channel->name }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ $offer->url }}" target="_blank" class="text-blue-500 hover:text-blue-700">
                                        {{ Str::limit($offer->url, 30) }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('owner.offers.edit', $offer) }}" 
                                       class="text-yellow-500 hover:text-yellow-700 mr-3">✏️</a>
                                    <form action="{{ route('owner.offers.destroy', $offer) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700" 
                                                onclick="return confirm('Удалить оффер?')">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        {{ $offers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>