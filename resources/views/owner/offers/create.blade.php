{{-- resources/views/owner/offers/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Создание нового оффера') }}
            </h2>
            <a href="{{ route('owner.offers.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Назад
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('owner.offers.store') }}" class="space-y-6">
                        @csrf

                        <!-- Для администратора - выбор рекламодателя -->
                        @if(isset($owners) && auth()->user()->isAdmin())
                            <div>
                                <label for="owner_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Рекламодатель <span class="text-red-500">*</span>
                                </label>
                                <select name="owner_id" id="owner_id" 
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('owner_id') border-red-500 @enderror"
                                        required>
                                    <option value="">Выберите рекламодателя</option>
                                    @foreach($owners as $owner)
                                        <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                            {{ $owner->name }} ({{ $owner->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('owner_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- Название компании -->
                        <div>
                            <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Название компании <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="company_name" id="company_name" 
                                   value="{{ old('company_name') }}"
                                   placeholder="ООО АвтоСервис"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('company_name') border-red-500 @enderror"
                                   required>
                            @error('company_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Гео -->
                        <div>
                            <label for="geo" class="block text-sm font-medium text-gray-700 mb-2">
                                Гео (страны/регионы) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="geo" id="geo" 
                                   value="{{ old('geo') }}"
                                   placeholder="Россия, СНГ, Европа, США"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('geo') border-red-500 @enderror"
                                   required>
                            <p class="text-xs text-gray-500 mt-1">Укажите страны или регионы, где действует оффер</p>
                            @error('geo')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Канал трафика -->
                        <div>
                            <label for="channel_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Канал трафика <span class="text-red-500">*</span>
                            </label>
                            <select name="channel_id" id="channel_id" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('channel_id') border-red-500 @enderror"
                                    required>
                                <option value="">Выберите канал</option>
                                @foreach($channels as $channel)
                                    <option value="{{ $channel->id }}" {{ old('channel_id') == $channel->id ? 'selected' : '' }}>
                                        {{ $channel->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('channel_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- URL оффера -->
                        <div>
                            <label for="url" class="block text-sm font-medium text-gray-700 mb-2">
                                URL оффера <span class="text-red-500">*</span>
                            </label>
                            <input type="url" name="url" id="url" 
                                   value="{{ old('url') }}"
                                   placeholder="https://example.com/offer"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('url') border-red-500 @enderror"
                                   required>
                            <p class="text-xs text-gray-500 mt-1">Полная ссылка на страницу оффера</p>
                            @error('url')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Описание -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Описание оффера <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" id="description" rows="6"
                                      placeholder="Опишите условия сотрудничества, требования к трафику, комиссионные и т.д."
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-500 @enderror"
                                      required>{{ old('description') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Подробное описание оффера для веб-мастеров</p>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Кнопки -->
                        <div class="flex justify-end gap-3 pt-4 border-t">
                            <a href="{{ route('owner.offers.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded transition-colors">
                                Отмена
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition-colors">
                                Создать оффер
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>