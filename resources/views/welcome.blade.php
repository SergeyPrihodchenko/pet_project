<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>AutoPartner - Партнерская программа для автобизнеса</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Дополнительные кастомные стили */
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
        </style>
    </head>
    <body class="antialiased font-sans bg-gradient-to-br from-gray-900 via-gray-800 to-black">
        <div class="bg-gray-900/50 text-white/90">
            <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white">
                <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                    <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                        @if (Route::has('login'))
                            <livewire:welcome.navigation />
                        @endif
                    </header>

                    <main class="mt-6 space-y-20">
                        <!-- Hero Section -->
                        <section class="text-center space-y-8">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-gradient-to-r from-[#FF2D20]/20 to-[#FF6B2C]/20 border border-[#FF2D20]/30 backdrop-blur-sm">
                                <span class="text-xs font-semibold tracking-wider text-[#FF6B2C]">🔥 ПАРТНЕРСКАЯ ПРОГРАММА</span>
                            </div>
                            
                            <h1 class="text-5xl md:text-7xl font-bold tracking-tight">
                                Зарабатывайте с
                                <span class="gradient-text">автобизнесом</span>
                            </h1>
                            
                            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                                Привлекайте клиентов в автосалоны, сервисы и магазины автозапчастей. 
                                Получайте до <span class="text-[#FF6B2C] font-bold">30% комиссии</span> с каждого привлеченного клиента
                            </p>
                            
                            <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                                <a href="#" class="px-8 py-4 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-xl font-semibold hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-105">
                                    Начать зарабатывать →
                                </a>
                                <a href="#" class="px-8 py-4 bg-gray-800/50 border border-gray-700 rounded-xl font-semibold hover:bg-gray-800 transition-all duration-300 backdrop-blur-sm">
                                    Как это работает?
                                </a>
                            </div>
                            
                            <!-- Статистика -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-16">
                                <div class="stats-card rounded-2xl p-6 border border-gray-800">
                                    <div class="text-3xl font-bold text-[#FF6B2C]">₽150,000+</div>
                                    <div class="text-sm text-gray-400 mt-2">Заработано партнерами</div>
                                    <div class="text-xs text-green-500 mt-1">↑ 234% за месяц</div>
                                </div>
                                <div class="stats-card rounded-2xl p-6 border border-gray-800">
                                    <div class="text-3xl font-bold text-[#FF6B2C]">1,247</div>
                                    <div class="text-sm text-gray-400 mt-2">Активных партнеров</div>
                                    <div class="text-xs text-green-500 mt-1">↑ 56 новых сегодня</div>
                                </div>
                                <div class="stats-card rounded-2xl p-6 border border-gray-800">
                                    <div class="text-3xl font-bold text-[#FF6B2C]">89%</div>
                                    <div class="text-sm text-gray-400 mt-2">Конверсия в продажу</div>
                                    <div class="text-xs text-green-500 mt-1">Выше рынка на 34%</div>
                                </div>
                            </div>
                        </section>

                        <!-- Преимущества -->
                        <section class="space-y-8">
                            <div class="text-center">
                                <h2 class="text-3xl md:text-4xl font-bold mb-4">Почему выбирают нас?</h2>
                                <p class="text-gray-400 max-w-2xl mx-auto">Создано партнерами для партнеров в автомобильной сфере</p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach([
                                    ['icon' => '💰', 'title' => 'Высокие комиссии', 'desc' => 'До 30% с каждого заказа, выплаты каждый день'],
                                    ['icon' => '⚡', 'title' => 'Мгновенные выплаты', 'desc' => 'Вывод средств на карту за 5 минут, минимальная сумма 500₽'],
                                    ['icon' => '📊', 'title' => 'Продвинутая статистика', 'desc' => 'Реальный времени отчеты, аналитика по каждому клиенту'],
                                    ['icon' => '🎯', 'title' => 'Эксклюзивные предложения', 'desc' => 'Специальные акции и повышенные ставки для топ-партнеров'],
                                    ['icon' => '🤝', 'title' => 'Персональный менеджер', 'desc' => 'Поддержка 24/7, помощь в продвижении'],
                                    ['icon' => '📱', 'title' => 'Мобильное приложение', 'desc' => 'Управляйте партнеркой прямо с телефона']
                                ] as $benefit)
                                <div class="group bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700 hover:border-[#FF2D20]/50 transition-all duration-300 hover-glow">
                                    <div class="text-4xl mb-4">{{ $benefit['icon'] }}</div>
                                    <h3 class="text-xl font-semibold mb-2 group-hover:text-[#FF6B2C] transition-colors">{{ $benefit['title'] }}</h3>
                                    <p class="text-gray-400 text-sm leading-relaxed">{{ $benefit['desc'] }}</p>
                                </div>
                                @endforeach
                            </div>
                        </section>

                        <!-- Как это работает -->
                        <section class="space-y-8">
                            <div class="text-center">
                                <h2 class="text-3xl md:text-4xl font-bold mb-4">Как начать зарабатывать?</h2>
                                <p class="text-gray-400 max-w-2xl mx-auto">Всего 3 простых шага отделяют вас от первого заработка</p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                @foreach([
                                    ['step' => '01', 'title' => 'Регистрация', 'desc' => 'Заполните анкету за 2 минуты и получите доступ к партнерскому кабинету'],
                                    ['step' => '02', 'title' => 'Продвижение', 'desc' => 'Используйте готовые материалы: ссылки, баннеры, виджеты'],
                                    ['step' => '03', 'title' => 'Заработок', 'desc' => 'Получайте комиссию с каждой продажи, выплаты каждый день']
                                ] as $step)
                                <div class="text-center relative">
                                    <div class="text-6xl font-black text-[#FF2D20]/20 mb-4">{{ $step['step'] }}</div>
                                    <div class="w-16 h-16 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                                        <span class="text-2xl">✓</span>
                                    </div>
                                    <h3 class="text-xl font-semibold mb-2">{{ $step['title'] }}</h3>
                                    <p class="text-gray-400 text-sm">{{ $step['desc'] }}</p>
                                </div>
                                @endforeach
                            </div>
                        </section>

                        <!-- Отзывы партнеров -->
                        <section class="space-y-8">
                            <div class="text-center">
                                <h2 class="text-3xl md:text-4xl font-bold mb-4">Что говорят партнеры?</h2>
                                <p class="text-gray-400 max-w-2xl mx-auto">Более 1000 партнеров уже зарабатывают с нами</p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach([
                                    ['name' => 'Алексей С.', 'role' => 'Владелец автосервиса', 'text' => 'За месяц привлек 47 клиентов. Очень удобная система отслеживания, все прозрачно и честно!', 'earned' => '+147,000₽'],
                                    ['name' => 'Марина К.', 'role' => 'Автоблогер', 'text' => 'Отличные условия для инфлюенсеров. Конверсия по моим ссылкам 15%, это очень высокий показатель.', 'earned' => '+234,000₽']
                                ] as $review)
                                <div class="bg-gray-800/30 rounded-2xl p-6 border border-gray-700">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="w-12 h-12 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-full flex items-center justify-center">
                                            <span class="text-xl">{{ substr($review['name'], 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-semibold">{{ $review['name'] }}</div>
                                            <div class="text-sm text-gray-500">{{ $review['role'] }}</div>
                                        </div>
                                    </div>
                                    <p class="text-gray-300 mb-4">{{ $review['text'] }}</p>
                                    <div class="text-[#FF6B2C] font-bold">{{ $review['earned'] }}</div>
                                </div>
                                @endforeach
                            </div>
                        </section>

                        <!-- CTA -->
                        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#FF2D20]/10 to-[#FF6B2C]/10 border border-[#FF2D20]/20 p-8 md:p-12 text-center">
                            <div class="relative z-10">
                                <h3 class="text-2xl md:text-3xl font-bold mb-4">Готовы начать зарабатывать?</h3>
                                <p class="text-gray-300 mb-6 max-w-2xl mx-auto">Присоединяйтесь к лучшей партнерской программе в автобизнесе</p>
                                <a href="#" class="inline-block px-8 py-4 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-xl font-semibold hover:shadow-lg hover:shadow-[#FF2D20]/50 transition-all duration-300 transform hover:scale-105">
                                    Стать партнером →
                                </a>
                            </div>
                        </section>
                    </main>

                    <footer class="py-16 text-center text-sm text-gray-400">
                        <div class="flex flex-wrap justify-center gap-8 mb-8">
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors">О программе</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors">Условия</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors">FAQ</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors">Контакты</a>
                            <a href="#" class="hover:text-[#FF6B2C] transition-colors">Блог</a>
                        </div>
                        <div class="flex justify-center gap-4 mb-8">
                            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-[#FF2D20] transition-colors cursor-pointer">📱</div>
                            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-[#FF2D20] transition-colors cursor-pointer">💬</div>
                            <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-[#FF2D20] transition-colors cursor-pointer">📧</div>
                        </div>
                        <div>© 2025 AutoPartner. Все права защищены.</div>
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html>