<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-background": "#fafafa",
                        "tertiary": "#34d399",
                        "on-tertiary-fixed-variant": "#047857",
                        "on-primary": "#0a0012",
                        "on-tertiary-fixed": "#003318",
                        "on-tertiary": "#001a12",
                        "on-secondary-fixed-variant": "#3f3f46",
                        "on-surface-variant": "#a1a1aa",
                        "tertiary-fixed-dim": "#6ee7b7",
                        "inverse-primary": "#5b21b6",
                        "surface-container-lowest": "#09090b",
                        "on-error": "#1a0000",
                        "surface": "#0c0c0f",
                        "surface-container-highest": "#1e1e22",
                        "surface-container": "#121215",
                        "on-primary-fixed": "#2e1065",
                        "secondary-fixed-dim": "#71717a",
                        "primary-fixed-dim": "#c4b5fd",
                        "secondary": "#71717a",
                        "error-container": "#3b1111",
                        "on-primary-container": "#ede9fe",
                        "surface-tint": "#a78bfa",
                        "secondary-container": "#27272a",
                        "on-secondary-container": "#a1a1aa",
                        "primary-container": "#7c3aed",
                        "tertiary-fixed": "#bbf7d0",
                        "inverse-on-surface": "#09090b",
                        "surface-container-high": "#18181b",
                        "outline": "#52525b",
                        "background": "#09090b",
                        "on-surface": "#fafafa",
                        "inverse-surface": "#fafafa",
                        "primary": "#a78bfa",
                        "surface-bright": "#18181b",
                        "secondary-fixed": "#a1a1aa",
                        "on-secondary": "#09090b",
                        "on-tertiary-container": "#bbf7d0",
                        "on-primary-fixed-variant": "#5b21b6",
                        "surface-variant": "#18181b",
                        "surface-dim": "#0c0c0f",
                        "on-secondary-fixed": "#18181b",
                        "tertiary-container": "#065f46",
                        "surface-container-low": "#0f0f12",
                        "outline-variant": "#27272a",
                        "error": "#ef4444",
                        "primary-fixed": "#ede9fe",
                        "on-error-container": "#fca5a5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Geist"],
                        "display": ["Geist"],
                        "body": ["Geist"],
                        "label": ["Geist"]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Geist', sans-serif;
            background-color: #09090b;
            color: #fafafa;
        }

        .glass-card {
            background: rgba(18, 18, 21, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid #27272a;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .active-tab-indicator {
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #a78bfa;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen">
    <!-- TopNavBar -->
    <header class="fixed top-0 w-full z-50 bg-[#09090b] border-b border-[#27272a]">
        <div class="flex justify-between items-center h-16 px-6 w-full max-w-7xl mx-auto">
            <div class="text-xl font-bold tracking-tighter text-[#fafafa]">Khmer Cafe</div>
            <nav class="hidden md:flex items-center gap-8 font-sans font-medium tracking-tight text-[#fafafa]">
                <a class="text-[#a1a1aa] hover:text-[#fafafa] transition-colors duration-200" href="{{ route('index') }}">Home</a>
                <a class="text-[#a1a1aa] hover:text-[#fafafa] transition-colors duration-200" href="{{ route('menu') }}">Menu</a>
                <a class="text-[#a1a1aa] hover:text-[#fafafa] transition-colors duration-200"
                    href="{{ route('about') }}">About</a>
                <a class="text-[#a1a1aa] hover:text-[#fafafa] transition-colors duration-200"
                    href="{{ route('contact') }}">Contact</a>
            </nav>
            <div class="flex items-center gap-4">
                <button
                    class="p-2 hover:bg-[#18181b] transition-colors duration-200 rounded-lg cursor-pointer active:scale-95 transition-transform">
                    <span class="material-symbols-outlined text-on-surface">search</span>
                </button>
                <a href="{{ route('cart') }}">
                <button
                    class="p-2 hover:bg-[#18181b] transition-colors duration-200 rounded-lg cursor-pointer active:scale-95 transition-transform relative">
                    <span class="material-symbols-outlined text-on-surface">shopping_bag</span>
                </button>
                </a>
                <button
                    class="p-2 hover:bg-[#18181b] transition-colors duration-200 rounded-lg cursor-pointer active:scale-95 transition-transform">
                    <span class="material-symbols-outlined text-on-surface">person</span>
                </button>
            </div>
        </div>
    </header>
    @yield('content')
    <!-- Footer -->
    <footer class="w-full py-12 border-t border-[#27272a] bg-[#09090b]">
        <div class="flex flex-col md:flex-row justify-between items-center px-8 max-w-7xl mx-auto gap-6">
            <div class="text-sm font-black text-[#fafafa] uppercase tracking-wider">Khmer Cafe</div>
            <div class="flex gap-8">
                <a class="text-xs tracking-wide text-[#a1a1aa] hover:text-violet-400 transition-colors opacity-80 hover:opacity-100"
                    href="#">Sustainability</a>
                <a class="text-xs tracking-wide text-[#a1a1aa] hover:text-violet-400 transition-colors opacity-80 hover:opacity-100"
                    href="#">Careers</a>
                <a class="text-xs tracking-wide text-[#a1a1aa] hover:text-violet-400 transition-colors opacity-80 hover:opacity-100"
                    href="#">Privacy</a>
                <a class="text-xs tracking-wide text-[#a1a1aa] hover:text-violet-400 transition-colors opacity-80 hover:opacity-100"
                    href="#">Terms</a>
            </div>
            <div class="text-xs tracking-wide text-[#a1a1aa] opacity-60">
                © 2026 Khmer Cafe. Ros Jeat Chnguy.
            </div>
        </div>
    </footer>
    <!-- BottomNavBar (Mobile Only) -->
    <nav
        class="md:hidden fixed bottom-0 left-0 w-full bg-[#09090b] border-t border-[#27272a] z-50 flex justify-around items-center h-16 px-4">
        <a class="flex flex-col items-center text-violet-400" href="#">
            <span class="material-symbols-outlined">home</span>
            <span class="text-[10px]">Home</span>
        </a>
        <a class="flex flex-col items-center text-violet-400" href="#">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">restaurant_menu</span>
            <span class="text-[10px]">Menu</span>
        </a>
        <a class="flex flex-col items-center text-[#a1a1aa]" href="#">
            <span class="material-symbols-outlined">favorite</span>
            <span class="text-[10px]">Saved</span>
        </a>
        <a class="flex flex-col items-center text-[#a1a1aa]" href="#">
            <span class="material-symbols-outlined">shopping_bag</span>
            <span class="text-[10px]">Cart</span>
        </a>
    </nav>
</body>

</html>
