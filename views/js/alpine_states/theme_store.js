// --- Theme Store ---
const THEME_KEY = 'user_theme';

// Utility to load saved theme
function loadTheme() {
	const saved = localStorage.getItem(THEME_KEY);
	if (saved === 'light' || saved === 'dark') return saved;

	// fallback: detect system preference
	return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

// Utility to save theme
function saveTheme(theme) {
	localStorage.setItem(THEME_KEY, theme);
}

// Alpine store
export const themeState = {
	current: loadTheme(),

	init() {
		// Apply theme at startup
		document.documentElement.setAttribute('data-theme', this.current);
	},

	toggle() {
		this.current = this.current === 'light' ? 'dark' : 'light';
		document.documentElement.setAttribute('data-theme', this.current);
		saveTheme(this.current);
	},

	set(theme) {
		this.current = theme === 'dark' ? 'dark' : 'light';
		document.documentElement.setAttribute('data-theme', this.current);
		saveTheme(this.current);
	},
};
