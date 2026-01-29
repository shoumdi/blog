<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>BlogReader - Discover Insights</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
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
                        "background-dark": "#102218",
                    },
                    fontFamily: {
                        "display": ["Inter"]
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
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark min-h-screen text-slate-900 dark:text-white transition-colors duration-300">
    <div class="layout-container flex h-full grow flex-col">
        <!-- Top Navigation Bar -->
        <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-slate-200 dark:border-[#28392f] px-6 md:px-10 py-3 bg-white dark:bg-background-dark sticky top-0 z-50">
            <div class="flex items-center gap-8">
                <div class="flex items-center gap-4 text-slate-900 dark:text-white">
                    <div class="size-8 bg-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-background-dark">bolt</span>
                    </div>
                    <h2 class="text-slate-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">BlogReader</h2>
                </div>
            </div>

        </header>
        <main class="flex flex-1 justify-center py-8">
            <div class="layout-content-container flex flex-col max-w-[1080px] flex-1 px-4 md:px-10">
                <!-- Headline Section -->
                <div class="mb-2">
                    <h1 class="text-slate-900 dark:text-white tracking-tight text-[32px] md:text-[40px] font-bold leading-tight pt-4">Public Posts Feed</h1>
                    <p class="text-slate-500 dark:text-[#9db9a8] text-base mt-2">Explore the latest stories, tutorials, and insights from our community.</p>
                </div>
                <!-- Filters / Chips -->
                <div class="flex gap-3 py-6 flex-wrap sticky top-[73px] bg-background-light dark:bg-background-dark z-40 overflow-x-auto no-scrollbar">
                    <div class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-primary px-4 cursor-pointer">
                        <a href='{{url("/user/posts?")}}' class="text-background-dark text-sm font-bold leading-normal">All Posts</a>
                    </div>
                    @foreach($categories as $category)
                    <div class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-slate-200 dark:bg-[#28392f] px-4 cursor-pointer hover:bg-slate-300 dark:hover:bg-[#344b3d] transition-colors">
                        <a href='{{url("/user/posts?") . http_build_query(["category"=>$category->id])}}' class="text-slate-900 dark:text-white text-sm font-medium leading-normal">{{$category->name}}</a>
                    </div>
                    @endforeach
                </div>
                <!-- Post Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 py-4">
                    <!-- Post Card 1 -->
                    @foreach($posts as $post)
                    <div class="flex flex-col gap-3 group cursor-pointer bg-white dark:bg-[#1a2e23] p-4 rounded-xl border border-slate-200 dark:border-transparent hover:border-primary transition-all duration-300 shadow-sm">
                        <img src="https://picsum.photos/400/300" class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg overflow-hidden relative" data-alt="Futuristic react server components visualization"'>
                        <div class="absolute inset-0 bg-background-dark/20 group-hover:bg-transparent transition-colors"></div>
                        </img>
                        <div class="flex flex-col flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 rounded bg-primary/20 text-primary text-[10px] font-bold uppercase tracking-wider">{{$post->category->name}}</span>
                            </div>
                            <h3 class="text-slate-900 dark:text-white text-lg font-bold leading-tight group-hover:text-primary transition-colors">{{$post->title}}</h3>
                            <p class="text-slate-600 dark:text-[#9db9a8] text-sm font-normal leading-relaxed mt-2 line-clamp-2">{{$post->body}}</p>
                            <div class="mt-auto pt-4 flex items-center justify-end">
                                <span class="material-symbols-outlined text-primary text-lg opacity-0 group-hover:opacity-100 transition-opacity">arrow_forward</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- Pagination Component -->
                <div class="flex items-center justify-center p-8 mt-4">
                    <a class="flex size-10 items-center justify-center text-slate-400 dark:text-white hover:text-primary transition-colors" href="#">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </a>
                    <div class="flex items-center gap-2 mx-4">
                        <a class="text-sm font-bold leading-normal flex size-10 items-center justify-center text-background-dark rounded-lg bg-primary" href="#">1</a>
                        <a class="text-sm font-medium leading-normal flex size-10 items-center justify-center text-slate-600 dark:text-white rounded-lg hover:bg-slate-200 dark:hover:bg-[#28392f] transition-colors" href="#">2</a>
                        <a class="text-sm font-medium leading-normal flex size-10 items-center justify-center text-slate-600 dark:text-white rounded-lg hover:bg-slate-200 dark:hover:bg-[#28392f] transition-colors" href="#">3</a>
                        <span class="text-slate-400 dark:text-white flex size-10 items-center justify-center">...</span>
                        <a class="text-sm font-medium leading-normal flex size-10 items-center justify-center text-slate-600 dark:text-white rounded-lg hover:bg-slate-200 dark:hover:bg-[#28392f] transition-colors" href="#">12</a>
                    </div>
                    <a class="flex size-10 items-center justify-center text-slate-400 dark:text-white hover:text-primary transition-colors" href="#">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                </div>
            </div>
        </main>
        <!-- Footer -->
        <footer class="border-t border-slate-200 dark:border-[#28392f] py-10 px-4 md:px-10 bg-white dark:bg-background-dark">
            <div class="max-w-[1080px] mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex flex-col items-center md:items-start gap-2">
                    <div class="flex items-center gap-2">
                        <div class="size-6 bg-primary/20 rounded-md flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-sm">bolt</span>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white">BlogReader</span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-[#9db9a8]">© 2023 BlogReader Inc. All rights reserved.</p>
                </div>
                <div class="flex gap-6">
                    <a class="text-slate-500 dark:text-[#9db9a8] hover:text-primary text-sm" href="#">Terms</a>
                    <a class="text-slate-500 dark:text-[#9db9a8] hover:text-primary text-sm" href="#">Privacy</a>
                    <a class="text-slate-500 dark:text-[#9db9a8] hover:text-primary text-sm" href="#">Cookies</a>
                    <a class="text-slate-500 dark:text-[#9db9a8] hover:text-primary text-sm" href="#">Support</a>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>