{{-- resources/views/components/layouts/app.blade.php --}}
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
            /* Кастомные стили */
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
            
            /* Скроллбар */
            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }
            
            ::-webkit-scrollbar-track {
                background: #1f2937;
            }
            
            ::-webkit-scrollbar-thumb {
                background: #FF2D20;
                border-radius: 4px;
            }
            
            ::-webkit-scrollbar-thumb:hover {
                background: #FF6B2C;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-gray-900 via-gray-800 to-black">
        <div class="min-h-screen">
            <!-- Navigation -->
            @livewire('navigation-menu')
            
            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-gray-800/50 backdrop-blur-sm border-b border-gray-700 shadow-lg sticky top-16 z-40">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
            
            <!-- Footer -->
            <footer class="bg-gray-900/50 border-t border-gray-800 mt-auto">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                    <div class="text-center text-gray-400 text-sm">
                        <p>© {{ date('Y') }} AutoPartner. Все права защищены.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>