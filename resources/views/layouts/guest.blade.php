<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Outfit', 'sans-serif'],
                        },
                    },
                },
            }
        </script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#fcfaff] relative overflow-hidden">
            <!-- Decorative Background Elements -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
                <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-indigo-50 blur-[120px] opacity-60"></div>
                <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] rounded-full bg-purple-50 blur-[120px] opacity-60"></div>
            </div>

            <div class="relative z-10 mb-10">
                <a href="/" class="text-4xl font-extrabold tracking-tight">
                    <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">UMKM</span><span class="text-gray-900">Lokal</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-white/70 backdrop-blur-xl shadow-2xl shadow-indigo-100/50 border border-white/50 overflow-hidden sm:rounded-[3rem] relative z-10">
                {{ $slot }}
            </div>

            <div class="mt-8 text-center relative z-10">
                <p class="text-sm text-gray-400 font-medium">
                    &copy; {{ date('Y') }} UMKM Lokal Indonesia. Semua hak dilindungi.
                </p>
            </div>
        </div>
    </body>
</html>
