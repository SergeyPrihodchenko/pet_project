<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>AutoPartner - Партнерская программа для автобизнеса</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Дополнительные кастомные стили */
            * {
                -webkit-tap-highlight-color: transparent;
            }
            
            .gradient-text {
                background: linear-gradient(135deg, #FF6B2C 0%, #FF2D20 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            
            .hover-glow:hover {
                box-shadow: 0 0 20px rgba(255, 45, 32, 0.3);
                transform: translateY(-2px);
                transition: all 0.3s ease;
            }
            
            .stats-card {
                background: linear-gradient(135deg, rgba(255, 45, 32, 0.1) 0%, rgba(255, 107, 44, 0.05) 100%);
                backdrop-filter: blur(10px);
            }
            
            /* Адаптивные настройки */
            @media (max-width: 768px) {
                .container-padding {
                    padding-left: 1rem;
                    padding-right: 1rem;
                }
                
                h1 {
                    font-size: 2.5rem !important;
                }
            }
            
            @media (max-width: 640px) {
                .stats-card {
                    padding: 1rem !important;
                }
                
                .stats-card .text-3xl {
                    font-size: 1.5rem !important;
                }
            }
            
            /* Анимации */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .animate-fade-in-up {
                animation: fadeInUp 0.6s ease-out;
            }
            
            /* Стили для форм */
            input, select, textarea {
                transition: all 0.3s ease;
            }
            
            input:focus, select:focus, textarea:focus {
                transform: scale(1.01);
            }
        </style>
    </head>
    <body class="antialiased font-sans bg-gradient-to-br from-gray-900 via-gray-800 to-black overflow-x-hidden">
        <div class="bg-gray-900/50 text-white/90 min-h-screen">
            <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white">
                <div class="relative w-full max-w-2xl px-4 sm:px-6 lg:max-w-7xl lg:px-8">
                    <!-- Header с навигацией -->
                    <header class="flex flex-col sm:flex-row items-center justify-between gap-4 py-6 sm:py-10">
                        <div class="flex items-center gap-2">
                            <div class="w-10 h-10 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-xl flex items-center justify-center">
                                <span class="text-white font-bold text-xl">A</span>
                            </div>
                            <span class="font-bold text-xl">AutoPartner</span>
                        </div>
                        
                        <div class="flex items-center gap-3 sm:gap-4">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" 
                                       class="px-4 sm:px-6 py-2 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg text-sm font-semibold hover:shadow-lg transition-all">
                                        Кабинет
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" 
                                       class="px-4 sm:px-6 py-2 text-gray-300 hover:text-white transition-colors text-sm font-medium">
                                        Вход
                                    </a>
                                    <a href="{{ route('register') }}" 
                                       class="px-4 sm:px-6 py-2 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-lg text-sm font-semibold hover:shadow-lg transition-all">
                                        Регистрация
                                    </a>
                                @endauth
                            @endif
                        </div>
                    </header>

                    <main class="mt-6 space-y-16 sm:space-y-20">
                        <!-- Hero Section -->
                        <section class="text-center space-y-6 sm:space-y-8 animate-fade-in-up">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-gradient-to-r from-[#FF2D20]/20 to-[#FF6B2C]/20 border border-[#FF2D20]/30 backdrop-blur-sm">
                                <span class="text-xs font-semibold tracking-wider text-[#FF6B2C]">🔥 ПАРТНЕРСКАЯ ПРОГРАММА</span>
                            </div>
                            
                            <h1 class="text-4xl sm:text-5xl md:text-7xl font-bold tracking-tight px-4">
                                Зарабатывайте с
                                <span class="gradient-text block sm:inline">автобизнесом</span>
                            </h1>
                            
                            <p class="text-base sm:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed px-4">
                                Привлекайте клиентов в автосалоны, сервисы и магазины автозапчастей. 
                                Получайте до <span class="text-[#FF6B2C] font-bold">30% комиссии</span> с каждого привлеченного клиента
                            </p>
                            
                            <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4 px-4">
                                <a href="{{ route('register') }}" 
                                   class="px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-xl font-semibold hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-105 text-center">
                                    Начать зарабатывать →
                                </a>
                                <a href="#how-it-works" 
                                   class="px-6 sm:px-8 py-3 sm:py-4 bg-gray-800/50 border border-gray-700 rounded-xl font-semibold hover:bg-gray-800 transition-all duration-300 backdrop-blur-sm text-center">
                                    Как это работает?
                                </a>
                            </div>
                            
                            <!-- Статистика -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 pt-12 sm:pt-16 px-4">
                                <div class="stats-card rounded-2xl p-4 sm:p-6 border border-gray-800 text-center sm:text-left">
                                    <div class="text-2xl sm:text-3xl font-bold text-[#FF6B2C]">₽150,000+</div>
                                    <div class="text-xs sm:text-sm text-gray-400 mt-2">Заработано партнерами</div>
                                    <div class="text-xs text-green-500 mt-1">↑ 234% за месяц</div>
                                </div>
                                <div class="stats-card rounded-2xl p-4 sm:p-6 border border-gray-800 text-center sm:text-left">
                                    <div class="text-2xl sm:text-3xl font-bold text-[#FF6B2C]">1,247</div>
                                    <div class="text-xs sm:text-sm text-gray-400 mt-2">Активных партнеров</div>
                                    <div class="text-xs text-green-500 mt-1">↑ 56 новых сегодня</div>
                                </div>
                                <div class="stats-card rounded-2xl p-4 sm:p-6 border border-gray-800 text-center sm:text-left">
                                    <div class="text-2xl sm:text-3xl font-bold text-[#FF6B2C]">89%</div>
                                    <div class="text-xs sm:text-sm text-gray-400 mt-2">Конверсия в продажу</div>
                                    <div class="text-xs text-green-500 mt-1">Выше рынка на 34%</div>
                                </div>
                            </div>
                        </section>

                        <!-- Преимущества -->
                        <section class="space-y-6 sm:space-y-8 px-4">
                            <div class="text-center">
                                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-3 sm:mb-4">Почему выбирают нас?</h2>
                                <p class="text-sm sm:text-base text-gray-400 max-w-2xl mx-auto">Создано партнерами для партнеров в автомобильной сфере</p>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                                @foreach([
                                    ['icon' => '💰', 'title' => 'Высокие комиссии', 'desc' => 'До 30% с каждого заказа, выплаты каждый день'],
                                    ['icon' => '⚡', 'title' => 'Мгновенные выплаты', 'desc' => 'Вывод средств на карту за 5 минут, минимальная сумма 500₽'],
                                    ['icon' => '📊', 'title' => 'Продвинутая статистика', 'desc' => 'Реального времени отчеты, аналитика по каждому клиенту'],
                                    ['icon' => '🎯', 'title' => 'Эксклюзивные предложения', 'desc' => 'Специальные акции и повышенные ставки для топ-партнеров'],
                                    ['icon' => '🤝', 'title' => 'Персональный менеджер', 'desc' => 'Поддержка 24/7, помощь в продвижении'],
                                    ['icon' => '📱', 'title' => 'Мобильное приложение', 'desc' => 'Управляйте партнеркой прямо с телефона']
                                ] as $benefit)
                                <div class="group bg-gray-800/30 backdrop-blur-sm rounded-2xl p-5 sm:p-6 border border-gray-700 hover:border-[#FF2D20]/50 transition-all duration-300 hover-glow">
                                    <div class="text-3xl sm:text-4xl mb-3 sm:mb-4">{{ $benefit['icon'] }}</div>
                                    <h3 class="text-lg sm:text-xl font-semibold mb-2 group-hover:text-[#FF6B2C] transition-colors">{{ $benefit['title'] }}</h3>
                                    <p class="text-gray-400 text-xs sm:text-sm leading-relaxed">{{ $benefit['desc'] }}</p>
                                </div>
                                @endforeach
                            </div>
                        </section>

                        <!-- Как это работает -->
                        <section id="how-it-works" class="space-y-6 sm:space-y-8 px-4">
                            <div class="text-center">
                                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-3 sm:mb-4">Как начать зарабатывать?</h2>
                                <p class="text-sm sm:text-base text-gray-400 max-w-2xl mx-auto">Всего 3 простых шага отделяют вас от первого заработка</p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                                @foreach([
                                    ['step' => '01', 'title' => 'Регистрация', 'desc' => 'Заполните анкету за 2 минуты и получите доступ к партнерскому кабинету'],
                                    ['step' => '02', 'title' => 'Продвижение', 'desc' => 'Используйте готовые материалы: ссылки, баннеры, виджеты'],
                                    ['step' => '03', 'title' => 'Заработок', 'desc' => 'Получайте комиссию с каждой продажи, выплаты каждый день']
                                ] as $step)
                                <div class="text-center">
                                    <div class="text-5xl sm:text-6xl font-black text-[#FF2D20]/20 mb-3 sm:mb-4">{{ $step['step'] }}</div>
                                    <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4 shadow-lg">
                                        <span class="text-xl sm:text-2xl">✓</span>
                                    </div>
                                    <h3 class="text-lg sm:text-xl font-semibold mb-2">{{ $step['title'] }}</h3>
                                    <p class="text-gray-400 text-xs sm:text-sm">{{ $step['desc'] }}</p>
                                </div>
                                @endforeach
                            </div>
                        </section>

                        <!-- Отзывы партнеров -->
                        <section class="space-y-6 sm:space-y-8 px-4">
                            <div class="text-center">
                                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-3 sm:mb-4">Что говорят партнеры?</h2>
                                <p class="text-sm sm:text-base text-gray-400 max-w-2xl mx-auto">Более 1000 партнеров уже зарабатывают с нами</p>
                            </div>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                @foreach([
                                    ['name' => 'Алексей С.', 'role' => 'Владелец автосервиса', 'text' => 'За месяц привлек 47 клиентов. Очень удобная система отслеживания, все прозрачно и честно!', 'earned' => '+147,000₽'],
                                    ['name' => 'Марина К.', 'role' => 'Автоблогер', 'text' => 'Отличные условия для инфлюенсеров. Конверсия по моим ссылкам 15%, это очень высокий показатель.', 'earned' => '+234,000₽']
                                ] as $review)
                                <div class="bg-gray-800/30 rounded-2xl p-5 sm:p-6 border border-gray-700">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="text-lg sm:text-xl">{{ substr($review['name'], 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-sm sm:text-base">{{ $review['name'] }}</div>
                                            <div class="text-xs sm:text-sm text-gray-500">{{ $review['role'] }}</div>
                                        </div>
                                    </div>
                                    <p class="text-gray-300 text-sm sm:text-base mb-4">{{ $review['text'] }}</p>
                                    <div class="text-[#FF6B2C] font-bold text-sm sm:text-base">{{ $review['earned'] }}</div>
                                </div>
                                @endforeach
                            </div>
                        </section>

                        <!-- CTA -->
                        <section class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-[#FF2D20]/10 to-[#FF6B2C]/10 border border-[#FF2D20]/20 p-6 sm:p-8 md:p-12 text-center mx-4">
                            <div class="relative z-10">
                                <h3 class="text-xl sm:text-2xl md:text-3xl font-bold mb-3 sm:mb-4">Готовы начать зарабатывать?</h3>
                                <p class="text-gray-300 text-sm sm:text-base mb-4 sm:mb-6 max-w-2xl mx-auto">Присоединяйтесь к лучшей партнерской программе в автобизнесе</p>
                                <a href="{{ route('register') }}" 
                                   class="inline-block px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-xl font-semibold hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-105 text-sm sm:text-base">
                                    Стать партнером →
                                </a>
                            </div>
                        </section>
                    </main>

                    <footer class="py-12 sm:py-16 text-center text-xs sm:text-sm text-gray-400 px-4">
                        <div class="flex flex-wrap justify-center gap-4 sm:gap-8 mb-6 sm:mb-8">
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors text-xs sm:text-sm">О программе</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors text-xs sm:text-sm">Условия</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors text-xs sm:text-sm">FAQ</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors text-xs sm:text-sm">Контакты</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors text-xs sm:text-sm">Блог</a>
                        </div>
                        <div class="flex justify-center gap-3 sm:gap-4 mb-6 sm:mb-8">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-[#FF2D20] transition-colors cursor-pointer text-sm sm:text-base">
                                📱
                            </div>
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-[#FF2D20] transition-colors cursor-pointer text-sm sm:text-base">
                                💬
                            </div>
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-[#FF2D20] transition-colors cursor-pointer text-sm sm:text-base">
                                📧
                            </div>
                        </div>
                        <div class="text-xs sm:text-sm">© 2025 AutoPartner. Все права защищены.</div>
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html>