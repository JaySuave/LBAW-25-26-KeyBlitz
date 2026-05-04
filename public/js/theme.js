// Theme toggle functionality
(function() {
    const getThemePreference = () => {
        const saved = localStorage.getItem('theme');
        if (saved) return saved;
        // Default to dark mode (current design)
        return 'dark';
    };

    const applyTheme = (theme) => {
        const html = document.documentElement;
        if (theme === 'light') {
            html.classList.add('light-mode');
            html.classList.remove('dark-mode');
        } else {
            html.classList.add('dark-mode');
            html.classList.remove('light-mode');
        }
        localStorage.setItem('theme', theme);
    };

    // Apply theme immediately
    applyTheme(getThemePreference());
})();

// Toggle button and icon update on DOMContentLoaded
const updateToggleIcon = (theme) => {
    const sunIcon = document.querySelector('.sun-icon');
    const moonIcon = document.querySelector('.moon-icon');
    
    if (sunIcon && moonIcon) {
        if (theme === 'light') {
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'block';
        } else {
            sunIcon.style.display = 'block';
            moonIcon.style.display = 'none';
        }
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const theme = localStorage.getItem('theme') || 'dark';
    updateToggleIcon(theme);
    
    // Toggle button handler
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.classList.contains('light-mode') ? 'light' : 'dark';
            const newTheme = current === 'dark' ? 'light' : 'dark';
            
            // Update classes
            document.documentElement.classList.toggle('light-mode');
            document.documentElement.classList.toggle('dark-mode');
            
            // Save preference
            localStorage.setItem('theme', newTheme);
            
            // Update icon
            updateToggleIcon(newTheme);
            
            // Remove focus so the toggle doesn't keep a lingering shadow/active style
            try { themeToggle.blur(); } catch (e) {  }
        });
    }
});
