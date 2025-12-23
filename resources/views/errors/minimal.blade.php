<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - {{ config('app.name') }}</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF5F15' // mirip Stisla primary
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center">
    <div class="w-full">
        <div class="max-w-md mx-auto px-4">
            <!-- Card -->
            <div class="bg-white rounded-xl shadow-md">
                <div class="border-b px-6 py-4 text-center">
                    <h4 class="text-lg font-semibold text-gray-800">
                        @yield('title')
                    </h4>
                </div>

                <div class="px-6 py-8 text-center">
                    <div class="text-6xl font-extrabold text-gray-400">
                        @yield('code')
                    </div>

                    <p class="mt-3 text-gray-600">
                        @yield('message')
                    </p>

                    <!-- Actions -->
                    <div class="mt-6 flex justify-center gap-3">
                        <button onclick="history.back()"
                            class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                            ← Kembali
                        </button>

                        <a href="{{ url('/') }}" class="px-4 py-2 rounded-md bg-primary text-white transition">
                            Home
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-sm text-gray-500 mt-6">
                Copyright {{ date('Y') }} © {{ config('app.name', 'Gandes') }}.
            </div>

        </div>
    </div>
</body>

</html>