<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || window.matchMedia('(prefers-color-scheme: dark)').matches }" x-init="() => { if (darkMode) document.documentElement.classList.add('dark'); else document.documentElement.classList.remove('dark'); }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Course Materials') - Course Material Hub</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col transition-colors duration-200">

    <!-- Skip to content (accessibility) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-primary-600 focus:text-white focus:rounded-xl">
        Skip to content
    </a>

    <!-- Navigation -->
    <nav class="sticky top-0 z-30 bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl border-b border-gray-200 dark:border-gray-700 transition-all duration-200"
         x-data="{ scrolled: false, mobileOpen: false }"
         x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 10)"
         :class="{ 'shadow-sm': scrolled }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo / Brand -->
                <a href="{{ route('documents.index') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-all duration-200 group-hover:scale-105">
                        <i class="bi bi-journal-bookmark-fill text-white text-lg"></i>
                    </div>
                    <span class="text-lg font-bold text-gray-900 dark:text-white hidden sm:block">
                        Course<span class="text-primary-600 dark:text-primary-400">Hub</span>
                    </span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('documents.index') }}" 
                       class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('documents.index') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-200' }}">
                        <i class="bi bi-house-fill text-base"></i>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('documents.create') }}" 
                       class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                              {{ request()->routeIs('documents.create') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-200' }}">
                        <i class="bi bi-upload text-base"></i>
                        <span>Upload</span>
                    </a>
                </div>

                <!-- Right side actions -->
                <div class="flex items-center gap-2">
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode); if (darkMode) document.documentElement.classList.add('dark'); else document.documentElement.classList.remove('dark');" 
                            class="p-2.5 rounded-xl text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-700 dark:hover:text-gray-200 transition-all duration-200"
                            :title="darkMode ? 'Switch to light mode' : 'Switch to dark mode'"
                            aria-label="Toggle dark mode">
                        <i x-show="!darkMode" class="bi bi-moon-stars text-lg"></i>
                        <i x-show="darkMode" class="bi bi-sun text-lg"></i>
                    </button>

                    <!-- Mobile menu button -->
                    <button @click="mobileOpen = !mobileOpen" 
                            class="md:hidden p-2.5 rounded-xl text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all duration-200"
                            aria-label="Toggle navigation menu">
                        <i x-show="!mobileOpen" class="bi bi-list text-xl"></i>
                        <i x-show="mobileOpen" class="bi bi-x-lg text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div x-show="mobileOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-3 space-y-1">
            <a href="{{ route('documents.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200
                      {{ request()->routeIs('documents.index') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="bi bi-house-fill text-lg"></i>
                Home
            </a>
            <a href="{{ route('documents.create') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200
                      {{ request()->routeIs('documents.create') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <i class="bi bi-upload text-lg"></i>
                Upload
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main id="main-content" class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 animate-slide-down" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <div class="flex items-center gap-3 p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-800 dark:text-emerald-200">
                        <div class="w-8 h-8 bg-emerald-100 dark:bg-emerald-800 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-check-circle-fill text-emerald-600 dark:text-emerald-400"></i>
                        </div>
                        <p class="text-sm font-medium flex-1">{{ session('success') }}</p>
                        <button @click="show = false" class="p-1 hover:bg-emerald-200 dark:hover:bg-emerald-800 rounded-lg transition-colors" aria-label="Dismiss">
                            <i class="bi bi-x-lg text-sm"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 animate-slide-down" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <div class="flex items-center gap-3 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl text-red-800 dark:text-red-200">
                        <div class="w-8 h-8 bg-red-100 dark:bg-red-800 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-exclamation-triangle-fill text-red-600 dark:text-red-400"></i>
                        </div>
                        <p class="text-sm font-medium flex-1">{{ session('error') }}</p>
                        <button @click="show = false" class="p-1 hover:bg-red-200 dark:hover:bg-red-800 rounded-lg transition-colors" aria-label="Dismiss">
                            <i class="bi bi-x-lg text-sm"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 animate-slide-down" x-data="{ show: true }" x-show="show">
                    <div class="p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl text-red-800 dark:text-red-200">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-red-100 dark:bg-red-800 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="bi bi-exclamation-triangle-fill text-red-600 dark:text-red-400"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium mb-2"><strong>Please fix the following errors:</strong></p>
                                <ul class="text-sm space-y-1 list-disc list-inside">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button @click="show = false" class="p-1 hover:bg-red-200 dark:hover:bg-red-800 rounded-lg transition-colors flex-shrink-0" aria-label="Dismiss">
                                <i class="bi bi-x-lg text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                    <div class="w-6 h-6 bg-gradient-to-br from-primary-500 to-primary-700 rounded-md flex items-center justify-center">
                        <i class="bi bi-journal-bookmark-fill text-white text-xs"></i>
                    </div>
                    <span>&copy; {{ date('Y') }} Course Material Hub. All rights reserved.</span>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-400 dark:text-gray-500">
                    <span class="flex items-center gap-1">
                        <i class="bi bi-cpu"></i>
                        Built with Laravel
                    </span>
                    <span class="w-1 h-1 bg-gray-300 dark:bg-gray-600 rounded-full"></span>
                    <span class="flex items-center gap-1">
                        <i class="bi bi-heart-fill text-red-400"></i>
                        For Students
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle (for modals) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>