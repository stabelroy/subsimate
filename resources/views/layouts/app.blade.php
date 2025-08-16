<!DOCTYPE html>
<html lang="nl" class="h-full scroll-smooth">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<title>Subsimate MVP</title>
	<meta name="color-scheme" content="light dark">
	@if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')) )
		@vite(['resources/css/app.css','resources/js/app.js'])
	@endif
</head>
<body class="min-h-screen h-full font-sans bg-gradient-to-br from-indigo-50 via-white to-emerald-50 dark:from-gray-900 dark:via-gray-900 dark:to-gray-800 text-gray-900 dark:text-gray-100 antialiased">
	<nav class="backdrop-blur bg-white/70 dark:bg-gray-900/70 border-b border-indigo-100 dark:border-gray-800 shadow-sm px-4 md:px-8 py-3 flex items-center justify-between gap-6">
		<div class="flex items-center gap-3">
			<a href="/" class="text-lg font-semibold tracking-tight bg-gradient-to-r from-indigo-600 to-emerald-600 bg-clip-text text-transparent">Subsimate</a>
			<span class="hidden md:inline-block text-xs px-2 py-0.5 rounded-full bg-indigo-100 dark:bg-indigo-800/50 text-indigo-700 dark:text-indigo-200">MVP</span>
		</div>
		<div class="flex items-center gap-4 text-sm">
			<a href="{{ route('projects.create') }}" class="inline-flex items-center gap-1 font-medium text-indigo-700 dark:text-indigo-300 hover:text-indigo-900 dark:hover:text-white transition">+ Nieuw project</a>
			<button type="button" id="themeToggle" class="h-8 w-8 inline-flex items-center justify-center rounded-md border border-indigo-200 dark:border-gray-700 hover:bg-indigo-100 dark:hover:bg-gray-700 transition" aria-label="Thema wisselen">
				<svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42M15.66 15.66l1.41 1.41M2 12h2m16 0h2M6.35 17.66l-1.42 1.42M18.36 5.64l-1.41 1.41"/></svg>
				<svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 0 1 11.21 3 7 7 0 1 0 21 12.79z"/></svg>
			</button>
		</div>
	</nav>
	<main class="max-w-5xl mx-auto w-full px-4 md:px-8 py-10">
		@if(session('status'))
			<div class="mb-6 flex items-start gap-3 p-4 rounded-lg border border-emerald-200 dark:border-emerald-700/60 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-200 text-sm shadow-sm">
				<svg class="w-5 h-5 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
				<div>{{ session('status') }}</div>
			</div>
		@endif
		{{ $slot ?? '' }}
	</main>
	<footer class="mt-12 py-8 text-center text-xs text-gray-500 dark:text-gray-500">
		&copy; {{ date('Y') }} Subsimate MVP • <span class="italic">Early prototype</span>
	</footer>
</body>
</html>
