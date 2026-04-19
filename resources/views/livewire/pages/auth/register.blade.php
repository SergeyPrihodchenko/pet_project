<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Регистрация</h2>
        <p class="text-gray-400 text-sm">Создайте новый аккаунт</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Имя')" class="text-gray-300" />
            <x-text-input id="name" 
                class="block mt-1 w-full bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] input-focus transition-all duration-300" 
                type="text" 
                name="name" 
                :value="old('name')" 
                required 
                autofocus 
                autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
            <x-text-input id="email" 
                class="block mt-1 w-full bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] input-focus transition-all duration-300" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Пароль')" class="text-gray-300" />
            <x-text-input id="password" 
                class="block mt-1 w-full bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] input-focus transition-all duration-300"
                type="password"
                name="password"
                required 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Подтвердите пароль')" class="text-gray-300" />
            <x-text-input id="password_confirmation" 
                class="block mt-1 w-full bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] input-focus transition-all duration-300"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role Selection -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('Регистрация как')" class="text-gray-300" />
            <select id="role" name="role" 
                class="block mt-1 w-full bg-gray-700/50 border-gray-600 text-white rounded-md shadow-sm focus:border-[#FF2D20] focus:ring-[#FF2D20] focus:ring-2 transition-all duration-300">
                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Рекламодатель</option>
                <option value="developer" {{ old('role') == 'developer' ? 'selected' : '' }}>Веб-мастер</option>
            </select>
            <p class="text-xs text-gray-500 mt-1">Выберите роль, соответствующую вашей деятельности</p>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-[#FF6B2C] hover:text-[#FF2D20] transition-colors" href="{{ route('login') }}">
                {{ __('Уже зарегистрированы?') }}
            </a>

            <button type="submit" 
                class="px-6 py-2.5 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg font-semibold text-white hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-105">
                {{ __('Зарегистрироваться') }}
            </button>
        </div>
    </form>
</x-guest-layout>