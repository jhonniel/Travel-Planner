import '../css/app.css';
import './bootstrap';

// Basic JavaScript functionality for the Travel Planner
document.addEventListener('DOMContentLoaded', function() {
    // Initialize any global JavaScript functionality here

    // Example: Form validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Add custom validation logic here if needed
        });
    });

    // Example: Auto-hide flash messages
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
            }, 300);
        }, 5000);
    });

    // Mobile menu functionality
    window.toggleMobileMenu = function() {
        const overlay = document.getElementById('mobile-menu-overlay');
        const sidebar = document.getElementById('mobile-sidebar');

        if (sidebar && overlay) {
            if (sidebar.classList.contains('hidden')) {
                sidebar.classList.remove('hidden');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('hidden');
                overlay.classList.add('hidden');
            }
        }
    };

    // Dropdown functionality
    window.toggleDropdown = function() {
        const dropdown = document.getElementById('user-dropdown');
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
    };

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('user-dropdown');
        const button = event.target.closest('button');

        if (dropdown && (!button || !button.onclick || button.onclick.toString().indexOf('toggleDropdown') === -1)) {
            dropdown.classList.add('hidden');
        }
    });
});
