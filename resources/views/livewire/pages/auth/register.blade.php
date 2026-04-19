<div>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white mb-2">Регистрация</h2>
        <p class="text-gray-400 text-sm">Создайте новый аккаунт</p>
    </div>

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-500/20 border border-red-500 rounded-lg">
            @foreach($errors->all() as $error)
                <p class="text-red-400 text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-300 mb-1">
                Имя
            </label>
            <input 
                id="name" 
                type="text" 
                name="name"
                value="{{ old('name') }}"
                required 
                autofocus
                autocomplete="name"
                class="block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] transition-all duration-300 px-4 py-2"
                placeholder="Ваше имя"
            >
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-1">
                Email
            </label>
            <input 
                id="email" 
                type="email" 
                name="email"
                value="{{ old('email') }}"
                required 
                autocomplete="username"
                class="block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] transition-all duration-300 px-4 py-2"
                placeholder="your@email.com"
            >
        </div>

        <!-- Role Selection -->
        <div>
            <label for="role" class="block text-sm font-medium text-gray-300 mb-1">
                Регистрация как
            </label>
            <select 
                id="role" 
                name="role"
                required
                class="block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] transition-all duration-300 px-4 py-2"
            >
                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Рекламодатель</option>
                <option value="developer" {{ old('role') == 'developer' ? 'selected' : '' }}>Веб-мастер</option>
            </select>
            <p class="text-xs text-gray-500 mt-1">Выберите роль, соответствующую вашей деятельности</p>
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-1">
                Пароль
            </label>
            <input 
                id="password" 
                type="password"
                name="password"
                required 
                autocomplete="new-password"
                class="block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] transition-all duration-300 px-4 py-2"
                placeholder="••••••••"
            >
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">
                Подтвердите пароль
            </label>
            <input 
                id="password_confirmation" 
                type="password"
                name="password_confirmation"
                required 
                autocomplete="new-password"
                class="block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white focus:border-[#FF2D20] focus:ring-[#FF2D20] transition-all duration-300 px-4 py-2"
                placeholder="••••••••"
            >
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button 
                type="submit" 
                class="w-full px-6 py-2.5 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg font-semibold text-white hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-[1.02]"
            >
                Зарегистрироваться
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center pt-4">
            <p class="text-sm text-gray-400">
                Уже есть аккаунт?
                <a href="{{ route('login') }}" class="text-[#FF6B2C] hover:text-[#FF2D20] font-semibold transition-colors">
                    Войти
                </a>
            </p>
        </div>
    </form>
</div>