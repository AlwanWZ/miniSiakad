// ==========================================
// DARK MODE THEME MANAGER - Simple & Proper
// ==========================================

(function() {
    'use strict';

    // Config
    const STORAGE_KEY = 'app_theme';
    const DARK_CLASS = 'dark-mode';
    const LIGHT_CLASS = 'light-mode';

    // Initialize theme on page load
    function init() {
        loadThemeFromStorage();
        setupButtonListeners();
        observeNewButtons();
    }

    // Load theme from localStorage and apply
    function loadThemeFromStorage() {
        const savedTheme = localStorage.getItem(STORAGE_KEY) || 'light';
        applyTheme(savedTheme);
    }

    // Apply theme to HTML
    function applyTheme(theme) {
        const html = document.documentElement;
        const isDark = theme === 'dark';

        if (isDark) {
            html.classList.add(DARK_CLASS);
            html.classList.remove(LIGHT_CLASS);
        } else {
            html.classList.remove(DARK_CLASS);
            html.classList.add(LIGHT_CLASS);
        }

        localStorage.setItem(STORAGE_KEY, theme);
        updateAllButtons(isDark);
    }

    // Setup listeners on existing buttons
    function setupButtonListeners() {
        const buttons = document.querySelectorAll('[data-toggle-theme]');
        buttons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleTheme(e);
            });
        });
    }

    // Watch for dynamically added buttons
    function observeNewButtons() {
        if (!window.MutationObserver) return;

        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) { // Element node
                            if (node.hasAttribute('data-toggle-theme')) {
                                node.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    toggleTheme(e);
                                });
                            }
                            node.querySelectorAll('[data-toggle-theme]').forEach(btn => {
                                btn.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    toggleTheme(e);
                                });
                            });
                        }
                    });
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    // Toggle between light and dark
    function toggleTheme(e) {
        if (e) e.preventDefault();
        
        const html = document.documentElement;
        const isDark = html.classList.contains(DARK_CLASS);
        const newTheme = isDark ? 'light' : 'dark';
        
        applyTheme(newTheme);
    }

    // Update all toggle buttons
    function updateAllButtons(isDark) {
        document.querySelectorAll('[data-toggle-theme]').forEach(btn => {
            updateButtonState(btn, isDark);
        });
    }

    // Update single button appearance
    function updateButtonState(btn, isDark) {
        if (!btn) return;

        // Update icon
        const icon = btn.querySelector('i');
        if (icon) {
            if (isDark) {
                icon.className = 'fas fa-sun';
            } else {
                icon.className = 'fas fa-moon';
            }
        }

        // Update text label if exists
        const label = btn.querySelector('[data-theme-label]');
        if (label) {
            label.textContent = isDark ? 'Light Mode' : 'Dark Mode';
        }

        // Update title
        btn.title = isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode';
    }

    // Global function to toggle theme
    window.toggleTheme = toggleTheme;

    // Global function to get current theme
    window.getCurrentTheme = function() {
        return localStorage.getItem(STORAGE_KEY) || 'light';
    };

    // Global function to set theme
    window.setTheme = function(theme) {
        if (theme === 'dark' || theme === 'light') {
            applyTheme(theme);
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

console.log('✓ Theme system loaded');
