<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Shutter Supply')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            orange: '#E87545',
                            dark: '#252A2E',
                            cream: '#F5F3EE',
                        }
                    }
                }
            }
        }
    </script>

    <script>
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') &&
             window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>

<body class="bg-brand-cream text-brand-dark dark:bg-[#181B1E] dark:text-gray-100 min-h-screen">

    <!-- Navigation -->
    <header class="bg-white dark:bg-[#22272B] border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-5 md:px-8 h-20 flex items-center justify-between">

            <a href="{{ route('home') }}"
               class="text-xl md:text-2xl font-extrabold tracking-tight">
                SHUTTER<span class="text-brand-orange">SUPPLY.</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium">

                <a href="{{ route('home') }}" class="hover:text-brand-orange">
                    Home
                </a>

                <a href="{{ route('shop') }}" class="hover:text-brand-orange">
                    Shop
                </a>

                <a href="{{ route('categories.index') }}" class="hover:text-brand-orange">
                    Categories
                </a>

                <a href="{{ route('cart.index') }}">Your Cart</a>

                <a href="#" class="hover:text-brand-orange">
                    Profile
                </a>

                <button id="themeToggle"
                        type="button"
                        class="border border-gray-300 dark:border-gray-600 rounded-full px-4 py-2 hover:text-brand-orange">
                    <span id="themeIcon">☾</span>
                    <span id="themeLabel">Dark Mode</span>
                </button>

                <a href="{{ route('products.index') }}"
   class="hover:text-brand-orange">
    Manage Products
</a>

            </div>

            <!-- Mobile Menu Button -->
            <button id="menuToggle"
                    type="button"
                    class="md:hidden text-2xl p-2"
                    aria-label="Toggle navigation"
                    aria-expanded="false">
                ☰
            </button>
        </nav>

        <!-- Mobile Navigation -->
        <div id="mobileMenu"
             class="hidden md:hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-[#22272B] px-5 py-5">

            <div class="flex flex-col gap-5 text-sm font-medium">

                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('shop') }}">Shop</a>
                <a href="{{ route('categories.index') }}">Categories</a>
                <a href="{{ route('cart.index') }}">Your Cart</a>
                <a href="#">Profile</a>

                <button id="mobileThemeToggle"
                        type="button"
                        class="text-left text-brand-orange">
                    Toggle Dark / Light Mode
                </button>

                <a href="{{ route('products.index') }}">
    Manage Products
</a>

            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-[#22272B] border-t border-gray-200 dark:border-gray-700 mt-16">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-7 text-center text-sm text-gray-500 dark:text-gray-400">
            &copy; {{ date('Y') }} Shutter Supply. All rights reserved.
        </div>
    </footer>

    <!-- Navigation and Theme Scripts -->
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        menuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuToggle.setAttribute('aria-expanded', String(!isHidden));
            menuToggle.textContent = isHidden ? '☰' : '✕';
        });

        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');

            localStorage.setItem('theme', isDark ? 'dark' : 'light');

            updateThemeButtons();
        }

        function updateThemeButtons() {
            const isDark = document.documentElement.classList.contains('dark');

            document.getElementById('themeIcon').textContent = isDark ? '☀' : '☾';
            document.getElementById('themeLabel').textContent = isDark ? 'Light Mode' : 'Dark Mode';
        }

        document.getElementById('themeToggle').addEventListener('click', toggleTheme);
        document.getElementById('mobileThemeToggle').addEventListener('click', toggleTheme);

        updateThemeButtons();
    </script>

</body>
</html>