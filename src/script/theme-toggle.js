class ThemeManager {
    constructor() {
        this.themeToggle = document.getElementById('themeToggle');
        this.themeIcon = document.getElementById('themeIcon');
        this.themeTooltip = document.getElementById('themeTooltip');
        this.currentTheme = localStorage.getItem('theme') || 'dark';
        this.init();
    }

    init() {
        this.applyTheme(this.currentTheme, false);
        this.themeToggle.addEventListener('click', () => this.toggleTheme());
    }

    toggleTheme() {
        const newTheme = this.currentTheme === 'dark' ? 'light' : 'dark';
        this.applyTheme(newTheme, true);
    }

    applyTheme(theme, animate = false) {
        this.currentTheme = theme;
        
        if (animate) {
            this.themeToggle.classList.add('rotating');
            setTimeout(() => this.themeToggle.classList.remove('rotating'), 600);
        }

        if (theme === 'light') {
            document.documentElement.setAttribute('data-theme', 'light');
            this.themeIcon.className = 'fas fa-sun';
            this.themeTooltip.textContent = 'Tema Claro';
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            this.themeIcon.className = 'fas fa-moon';
            this.themeTooltip.textContent = 'Tema Escuro';
        }

        localStorage.setItem('theme', theme);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.themeManager = new ThemeManager();
});
