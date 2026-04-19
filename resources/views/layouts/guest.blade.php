<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AutoPartner') }} - Партнерская программа для автобизнеса</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Дополнительные стили */
            .gradient-bg {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            
            .auth-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
            }
            
            .input-focus:focus {
                box-shadow: 0 0 0 3px rgba(255, 45, 32, 0.1);
                border-color: #FF2D20;
                transform: translateY(-1px);
            }
            
            /* Анимации */
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .animate-fade-in {
                animation: fadeIn 0.5s ease-out;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-gray-900 via-gray-800 to-black">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <!-- Logo и бренд -->
            <div class="text-center mb-6 animate-fade-in">
                <a href="/" wire:navigate class="inline-flex flex-col items-center group">
                    <div class="w-20 h-20 bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] rounded-2xl flex items-center justify-center shadow-2xl transition-transform group-hover:scale-105 mb-3">
                        <span class="text-white font-bold text-4xl">A</span>
                    </div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-[#FF2D20] to-[#FF6B2C] bg-clip-text text-transparent">
                        AutoPartner
                    </h1>
                    <p class="text-gray-400 text-sm mt-1">Партнерская программа для автобизнеса</p>
                </a>
            </div>

            <!-- Карточка авторизации -->
            <div class="w-full sm:max-w-md animate-fade-in" style="animation-delay: 0.1s">
                <div class="bg-gray-800/50 backdrop-blur-sm border border-gray-700 shadow-2xl overflow-hidden sm:rounded-2xl transition-all duration-300 hover:shadow-[#FF2D20]/10">
                    <div class="px-6 py-8">
                        {{ $slot }}
                    </div>
                </div>
                
                <!-- Дополнительная информация -->
                <div class="text-center mt-6 text-xs text-gray-500">
                    <p class="flex items-center justify-center gap-2">
                        <span class="inline-block w-1 h-1 bg-[#FF2D20] rounded-full"></span>
                        Защищено SSL шифрованием
                        <span class="inline-block w-1 h-1 bg-[#FF2D20] rounded-full"></span>
                    </p>
                    <p class="mt-2">
                        © {{ date('Y') }} AutoPartner. Все права защищены.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>