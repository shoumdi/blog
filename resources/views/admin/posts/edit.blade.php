<!DOCTYPE html>

<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Create post</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
</head>

<body class="flex items-center justify-center bg-green-950 dark:bg-background-dark min-h-screen text-slate-900 dark:text-white transition-colors duration-200">

    <div class="dark:bg-[#1c2720] rounded-xl border border-slate-200 dark:border-[#3b5445] p-6 shadow-sm
        w-full max-w-md rounded-xl shadow-2xl transform transition-all">

        <div class="flex items-center justify-between pb-3">
            <h3 class="text-slate-900 dark:text-white text-xl font-bold">Add New Post</h3>
            <button id="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form class="flex flex-col gap-5" action="{{ url('/admin/posts') }}" method='POST'>
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $post->id }}">
            <div class="flex flex-col gap-2">
                <label class="text-slate-700 dark:text-white text-sm font-semibold">{{$post->title}}</label>
                <input class="form-input rounded-lg text-slate-900 dark:text-white focus:ring-1 focus:ring-primary border-slate-300 dark:border-[#3b5445] bg-slate-50 dark:bg-[#102218] h-12 px-4 text-base transition-all" name="title" placeholder="e.g. Web Development"  value="{{ $post->title }}"/>
                <p class="text-slate-400 dark:text-[#9db9a8] text-xs">The name is how it appears on your sssssssss.</p>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-slate-700 dark:text-white text-sm font-semibold">Slug</label>
                <input class="form-input rounded-lg text-slate-900 dark:text-white focus:ring-1 focus:ring-primary border-slate-300 dark:border-[#3b5445] bg-slate-50 dark:bg-[#102218] h-12 px-4 text-base transition-all" name="slug" placeholder="web-development" value="{{ $post->slug }}" />
                <p class="text-slate-400 dark:text-[#9db9a8] text-xs">The name is how it appears on your site.</p>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-slate-700 dark:text-white text-sm font-semibold">Parent Category</label>
                <select class="form-select rounded-lg text-slate-900 dark:text-white focus:ring-1 focus:ring-primary border-slate-300 dark:border-[#3b5445] bg-slate-50 dark:bg-[#102218] h-12 px-4 transition-all" name="category_id">
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @if ($category->id === $post->category_id) selected @endif>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-slate-700 dark:text-white text-sm font-semibold">Body</label>
                <textarea class="form-textarea rounded-lg text-slate-900 resize-none dark:text-white focus:ring-1 focus:ring-primary border-slate-300 dark:border-[#3b5445] bg-slate-50 dark:bg-[#102218] min-h-[120px] p-4 text-base transition-all" name="body" placeholder="write to your heart content...">{{ $post->body }}</textarea>
            </div>
            <button
                class="w-full bg-green-600 hover:bg-primary/90 text-background-dark font-bold py-3 
                rounded-lg flex items-center justify-center gap-2 transition-transform active:scale-95" type="submit">
                <span class="material-symbols-outlined">add_circle</span>
                Add Post
            </button>
        </form>

    </div>

</body>

</html>