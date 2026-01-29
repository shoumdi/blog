<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Split Mode Entry Page | BlogPlatform</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec6d",
                        "background-light": "#f6f8f7",
                        "background-dark": "#0a0a0c",
                        "accent-blue": "#4f46e5",
                        "deep-navy": "#101827",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .split-pane {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .pane-container:hover .split-pane:not(:hover) {
            flex-grow: 0.7;
            opacity: 0.6;
        }

        .pane-container:hover .split-pane:hover {
            flex-grow: 1.3;
            opacity: 1;
        }

        .glass-effect {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.03);
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-white selection:bg-primary selection:text-black overflow-hidden">
    <!-- Navigation Header -->
    <header class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-10 py-6">
        <div class="flex items-center gap-3">
            <div class="size-8 text-primary">
                <svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_6_543)">
                        <path d="M42.1739 20.1739L27.8261 5.82609C29.1366 7.13663 28.3989 10.1876 26.2002 13.7654C24.8538 15.9564 22.9595 18.3449 20.6522 20.6522C18.3449 22.9595 15.9564 24.8538 13.7654 26.2002C10.1876 28.3989 7.13663 29.1366 5.82609 27.8261L20.1739 42.1739C21.4845 43.4845 24.5355 42.7467 28.1133 40.548C30.3042 39.2016 32.6927 37.3073 35 35C37.3073 32.6927 39.2016 30.3042 40.548 28.1133C42.7467 24.5355 43.4845 21.4845 42.1739 20.1739Z" fill="currentColor"></path>
                    </g>
                    <defs>
                        <clippath id="clip0_6_543">
                            <rect fill="white" height="48" width="48"></rect>
                        </clippath>
                    </defs>
                </svg>
            </div>
            <h2 class="text-white text-xl font-bold leading-tight tracking-tight">Blog</h2>
        </div>

    </header>
    <!-- Main Split Container -->
    <main class="pane-container flex h-screen w-full relative">
        <!-- Left Side: Readers -->
        <section class="split-pane group relative flex flex-1 flex-col items-center justify-center px-12 text-center overflow-hidden border-r border-white/5 bg-background-dark">
            <!-- Background Decorative Element -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-primary/5 rounded-full blur-[120px] pointer-events-none transition-all group-hover:bg-primary/10"></div>
            <div class="relative z-10 max-w-md flex flex-col items-center">
                <div class="mb-8 p-6 rounded-2xl bg-primary/10 border border-primary/20 text-primary transition-transform group-hover:scale-110">
                    <span class="material-symbols-outlined !text-6xl">menu_book</span>
                </div>
                <h1 class="text-white text-5xl font-black leading-tight tracking-tight mb-4 @[480px]:text-6xl">
                    For Readers
                </h1>
                <p class="text-gray-400 text-lg font-normal leading-relaxed mb-10">
                    Explore the latest insights in tech, design, and engineering. Join the community of lifelong learners and stay ahead.
                </p>
                <button class="group/btn relative flex min-w-[200px] items-center justify-center gap-2 overflow-hidden rounded-lg h-14 px-8 bg-primary text-black text-lg font-bold transition-all hover:shadow-[0_0_30px_rgba(19,236,109,0.4)] active:scale-95">
                    <span>Start Reading</span>
                    <span class="material-symbols-outlined text-xl transition-transform group-hover/btn:translate-x-1">arrow_forward</span>
                </button>
            </div>
            <!-- Visualization placeholder -->
            <div class="absolute bottom-12 w-full max-w-xs opacity-20 grayscale group-hover:grayscale-0 group-hover:opacity-40 transition-all">
                <div class="h-32 w-full bg-gradient-to-t from-primary/40 to-transparent rounded-t-xl" data-alt="Abstract glowing circuit pattern for readers"></div>
            </div>
        </section>
        <!-- Right Side: Admins -->
        <section class="split-pane group relative flex flex-1 flex-col items-center justify-center px-12 text-center overflow-hidden bg-deep-navy">
            <!-- Background Decorative Element -->
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-accent-blue/5 rounded-full blur-[120px] pointer-events-none transition-all group-hover:bg-accent-blue/10"></div>
            <div class="relative z-10 max-w-md flex flex-col items-center">
                <div class="mb-8 p-6 rounded-2xl bg-accent-blue/10 border border-accent-blue/20 text-accent-blue transition-transform group-hover:scale-110">
                    <span class="material-symbols-outlined !text-6xl">analytics</span>
                </div>
                <h1 class="text-white text-5xl font-black leading-tight tracking-tight mb-4 @[480px]:text-6xl">
                    For Admins
                </h1>
                <p class="text-gray-400 text-lg font-normal leading-relaxed mb-10">
                    Scale your voice. Manage posts, track real-time analytics, and curate the perfect reading experience for your audience.
                </p>
                <a href="{{ url('admin/categories') }}" class="group/btn relative flex min-w-[200px] items-center justify-center gap-2 overflow-hidden rounded-lg h-14 px-8 bg-accent-blue text-white text-lg font-bold transition-all hover:shadow-[0_0_30px_rgba(79,70,229,0.4)] active:scale-95">
                    <span>Manage Blog</span>
                    <span class="material-symbols-outlined text-xl transition-transform group-hover/btn:translate-x-1">dashboard</span>
                </a>
            </div>
            <!-- Visualization placeholder -->
            <div class="absolute bottom-12 w-full max-w-xs opacity-20 grayscale group-hover:grayscale-0 group-hover:opacity-40 transition-all">
                <div class="h-32 w-full bg-gradient-to-t from-accent-blue/40 to-transparent rounded-t-xl" data-alt="Modern data visualization chart for administrators"></div>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <footer class="fixed bottom-0 left-0 right-0 z-50 flex items-center justify-center gap-12 py-8 px-10 pointer-events-none">
        <div class="flex items-center gap-8 pointer-events-auto">
            <a class="text-gray-500 hover:text-gray-300 text-xs font-medium tracking-widest uppercase transition-colors" href="#">API Documentation</a>
            <div class="w-1 h-1 bg-gray-700 rounded-full"></div>
            <a class="text-gray-500 hover:text-gray-300 text-xs font-medium tracking-widest uppercase transition-colors" href="#">Platform Status</a>
            <div class="w-1 h-1 bg-gray-700 rounded-full"></div>
            <a class="text-gray-500 hover:text-gray-300 text-xs font-medium tracking-widest uppercase transition-colors" href="#">Terms of Service</a>
        </div>
        <p class="absolute right-10 text-gray-600 text-xs font-medium uppercase tracking-widest">© 2024 BlogPlatform Inc.</p>
    </footer>
</body>

</html>