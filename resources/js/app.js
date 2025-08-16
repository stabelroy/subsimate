import './bootstrap';

// Theme toggle (light/dark) with localStorage persistence
const toggleBtn = document.getElementById('themeToggle');
const root = document.documentElement;
const pref = localStorage.getItem('theme');
if (pref === 'dark' || (!pref && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
	root.classList.add('dark');
}
if (toggleBtn) {
	toggleBtn.addEventListener('click', () => {
		root.classList.toggle('dark');
		const isDark = root.classList.contains('dark');
		localStorage.setItem('theme', isDark ? 'dark' : 'light');
	});
}
