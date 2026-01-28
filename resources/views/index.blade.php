<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-neutral-900">
    <main >
        <form class="flex flex-col gap-5 w-[35%] mx-auto" action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="flex flex-col gap-2">
                <label class="text-slate-700 dark:text-white text-sm font-semibold">Name</label>
                <input class="form-input rounded-lg text-slate-900 dark:text-white focus:ring-1 focus:ring-primary border-slate-300 dark:border-[#3b5445] bg-slate-50 dark:bg-[#102218] h-12 px-4 text-base transition-all" name="name" placeholder="e.g. Web Development" />
                <p class="text-slate-400 dark:text-[#9db9a8] text-xs">The name is how it appears on your site.</p>
            </div>
    
            <div class="flex flex-col gap-2">
                <label class="text-slate-700 dark:text-white text-sm font-semibold">Description</label>
                <textarea class="form-textarea rounded-lg text-slate-900 resize-none dark:text-white focus:ring-1 focus:ring-primary border-slate-300 dark:border-[#3b5445] bg-slate-50 dark:bg-[#102218] min-h-[120px] p-4 text-base transition-all" name="description" placeholder="Brief description of this category..."></textarea>
            </div>
            <button class="w-full bg-green-400 hover:bg-green-400/90 text-green-950 font-bold py-3 rounded-lg flex items-center justify-center gap-2 transition-transform active:scale-95" type="submit">
                <span class="material-symbols-outlined">add_circle</span>
                AddCategory
            </button>
        </form>
    </main>
</body>

</html>