<x-layout>
<div class="max-w-3xl">
	<h1 class="text-3xl font-semibold tracking-tight mb-2 bg-gradient-to-r from-indigo-600 to-emerald-600 bg-clip-text text-transparent">Project Intake</h1>
	<p class="text-sm text-gray-600 dark:text-gray-400 mb-8">Vul hieronder de kerngegevens van je project in. We gebruiken dit om direct passende subsidies & tenders te scoren.</p>
	<form method="post" action="{{ route('projects.store') }}" class="space-y-8">@csrf
		<div class="grid gap-6 md:grid-cols-2">
			<div class="md:col-span-2">
				<label class="block text-xs font-semibold tracking-wide text-gray-700 dark:text-gray-300 uppercase">Naam</label>
				<input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border border-indigo-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
				@error('name')<p class="mt-1 text-red-600 text-xs font-medium">{{ $message }}</p>@enderror
			</div>
			<div>
				<label class="block text-xs font-semibold tracking-wide text-gray-700 dark:text-gray-300 uppercase">Sector</label>
				<input name="sector" value="{{ old('sector') }}" class="mt-1 w-full rounded-md border border-indigo-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="bouw / zorg / energie / innovatie" required>
				@error('sector')<p class="mt-1 text-red-600 text-xs font-medium">{{ $message }}</p>@enderror
			</div>
			<div>
				<label class="block text-xs font-semibold tracking-wide text-gray-700 dark:text-gray-300 uppercase">Regio</label>
				<input name="region" value="{{ old('region') }}" class="mt-1 w-full rounded-md border border-indigo-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="noord-holland / landelijk" required>
				@error('region')<p class="mt-1 text-red-600 text-xs font-medium">{{ $message }}</p>@enderror
			</div>
			<div>
				<label class="block text-xs font-semibold tracking-wide text-gray-700 dark:text-gray-300 uppercase">Budget (€)</label>
				<input type="number" name="budget_eur" value="{{ old('budget_eur') }}" class="mt-1 w-full rounded-md border border-indigo-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
				@error('budget_eur')<p class="mt-1 text-red-600 text-xs font-medium">{{ $message }}</p>@enderror
			</div>
		</div>
		<div>
			<label class="block text-xs font-semibold tracking-wide text-gray-700 dark:text-gray-300 uppercase">Beschrijving</label>
			<textarea name="description" rows="6" class="mt-1 w-full rounded-md border border-indigo-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 px-3 py-2 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Beschrijf doel, aanpak, impact..." required>{{ old('description') }}</textarea>
			@error('description')<p class="mt-1 text-red-600 text-xs font-medium">{{ $message }}</p>@enderror
		</div>
		<div class="flex items-center gap-4">
			<button class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-gradient-to-r from-indigo-600 to-emerald-600 text-white text-sm font-medium shadow hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
				Opslaan & Match
			</button>
			<a href="/" class="text-xs text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition">Annuleren</a>
		</div>
	</form>
</div>
</x-layout>
