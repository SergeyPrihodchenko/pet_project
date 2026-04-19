<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Добро пожаловать!</h2>
        <p class="text-gray-400 text-sm">Войдите в свой аккаунт</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-gray-300" />
            <x-text-input id="email" 
                class="block mt-1 w-full bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] input-focus transition-all duration-300" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus 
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
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" 
                    class="rounded border-gray-600 bg-gray-700/50 text-[#FF2D20] shadow-sm focus:ring-[#FF2D20] focus:ring-2" 
                    name="remember">
                <span class="ms-2 text-sm text-gray-400">{{ __('Запомнить меня') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="text-sm text-[#FF6B2C] hover:text-[#FF2D20] transition-colors" href="{{ route('password.request') }}">
                    {{ __('Забыли пароль?') }}
                </a>
            @endif

            <button type="submit" 
                class="px-6 py-2.5 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg font-semibold text-white hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-105">
                {{ __('Войти') }}
            </button>
        </div>

        <!-- Регистрация -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-400">
                Нет аккаунта?
                <a href="{{ route('register') }}" class="text-[#FF6B2C] hover:text-[#FF2D20] font-semibold transition-colors">
                    Зарегистрироваться
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>