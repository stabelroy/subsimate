<x-layout>
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
	<div>
		<a href="{{ route('projects.matches', $project) }}" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
			Terug
		</a>
		<h1 class="text-3xl font-semibold tracking-tight mt-3 bg-gradient-to-r from-indigo-600 to-emerald-600 bg-clip-text text-transparent">Voorstel</h1>
		<p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Opportunity: <span class="font-medium">{{ $proposal->opportunity->title }}</span></p>
	</div>
	<div class="flex items-center gap-3">
		<span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-semibold bg-indigo-100 dark:bg-indigo-800/50 text-indigo-700 dark:text-indigo-200 uppercase tracking-wide">{{ $proposal->status }}</span>
		<button id="copyProposal" data-content="{{ base64_encode($proposal->content) }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md border border-indigo-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 text-xs font-medium hover:bg-indigo-50 dark:hover:bg-gray-700 transition">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
			Kopieer
		</button>
	</div>
</div>
<article class="prose prose-sm md:prose-base prose-indigo dark:prose-invert max-w-none bg-white/70 dark:bg-gray-900/60 backdrop-blur px-6 py-6 rounded-xl border border-indigo-100 dark:border-gray-800 shadow-sm leading-relaxed">
	{!! nl2br(e($proposal->content)) !!}
</article>
<script>
	(function(){
		const btn=document.getElementById('copyProposal');
		if(!btn) return;
		btn.addEventListener('click',()=>{
			try {
				const decoded=atob(btn.dataset.content||'');
				navigator.clipboard.writeText(decoded);
				btn.classList.add('ring-2','ring-emerald-500');
				btn.innerHTML = '<span class="text-emerald-600 dark:text-emerald-400 font-semibold">Gekopieerd</span>';
				setTimeout(()=>{ location.reload(); },1300);
			} catch(e) {
				alert('Kopiëren mislukt');
			}
		});
	})();
</script>
</x-layout>
