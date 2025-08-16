<x-layout>
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
	<div>
		<h1 class="text-3xl font-semibold tracking-tight mb-2 bg-gradient-to-r from-indigo-600 to-emerald-600 bg-clip-text text-transparent">Matches</h1>
		<p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 font-medium">Project: <span class="normal-case capitalize text-gray-700 dark:text-gray-200">{{ $project->name }}</span></p>
		<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Sector: <span class="font-medium">{{ $project->sector }}</span> · Regio: <span class="font-medium">{{ $project->region }}</span> · Budget: <span class="font-medium">€{{ number_format($project->budget_eur,0,',','.') }}</span></p>
	</div>
	<div class="flex items-center gap-3">
		<a href="{{ route('projects.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-indigo-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 text-indigo-700 dark:text-indigo-300 text-sm font-medium hover:bg-indigo-50 dark:hover:bg-gray-700 transition">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
			Nieuw project
		</a>
	</div>
</div>

<div class="overflow-x-auto rounded-lg border border-indigo-100 dark:border-gray-800 shadow-sm bg-white/60 dark:bg-gray-900/60 backdrop-blur">
	<table class="w-full text-sm">
		<thead class="bg-indigo-50/70 dark:bg-gray-800/60 text-gray-700 dark:text-gray-300">
		<tr class="divide-x divide-indigo-100 dark:divide-gray-800">
			<th class="p-3 text-left font-medium">Opportunity</th>
			<th class="p-3 text-left font-medium">Deadline</th>
			<th class="p-3 text-center font-medium">Score</th>
			<th class="p-3 text-left font-medium w-1/2">Reden</th>
			<th class="p-3"></th>
		</tr>
		</thead>
		<tbody class="divide-y divide-indigo-100 dark:divide-gray-800">
		@foreach($matches as $match)
			<tr class="hover:bg-indigo-50/50 dark:hover:bg-gray-800/40 transition">
				<td class="p-3 align-top">
					<div class="font-medium text-gray-900 dark:text-gray-100 leading-tight">{{ $match->opportunity->title }}</div>
					<div class="mt-0.5 text-[11px] uppercase tracking-wide text-indigo-600 dark:text-indigo-400 font-semibold">{{ $match->opportunity->type }}</div>
				</td>
				<td class="p-3 align-top text-gray-700 dark:text-gray-300">{{ optional($match->opportunity->deadline)->format('Y-m-d') ?? '–' }}</td>
				<td class="p-3 align-top">
					<div class="flex items-center justify-center">
						<span class="inline-flex items-center justify-center h-8 w-8 rounded-full text-[11px] font-bold bg-gradient-to-br from-indigo-600 to-emerald-600 text-white shadow">{{ $match->score }}</span>
					</div>
				</td>
				<td class="p-3 align-top text-gray-700 dark:text-gray-300 leading-relaxed">{{ $match->reasoning }}</td>
				<td class="p-3 align-top text-right">
					<form method="post" action="{{ route('proposals.generate', [$project, $match->opportunity]) }}" class="inline-block">@csrf
						<button class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-gradient-to-r from-emerald-600 to-indigo-600 text-white text-xs font-medium shadow hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
							Genereer voorstel
						</button>
					</form>
				</td>
			</tr>
		@endforeach
		</tbody>
	</table>
</div>
</x-layout>
