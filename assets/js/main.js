/**
 * main.js - LISTEC Main JavaScript
 * Handles UI interactions including navbar, mobile menu, and chatbot toggle.
 */

// Safe variable declaration - prevents "redeclaration of const" error
// Use 'var' to allow redeclaration if this file is loaded multiple times
var navbar = document.querySelector('.navbar');
var mobileToggle = document.getElementById('mobileToggle');
var mobileMenu = document.getElementById('mobileMenu');
var searchBtn = document.querySelector('.search-btn');

// Chat toggle - check if it already exists in window to avoid redeclaration
if (typeof window.chatToggle === 'undefined') {
    window.chatToggle = document.getElementById('chatToggle');
}

// Check for chat container
if (typeof window.chatContainer === 'undefined') {
    window.chatContainer = document.getElementById('chatbot-container');
}

// ============================================
// MOBILE MENU TOGGLE
// ============================================
if (mobileToggle && mobileMenu) {
    mobileToggle.addEventListener('click', function() {
        // Toggle menu visibility
        if (mobileMenu.style.display === 'block') {
            mobileMenu.style.display = 'none';
        } else {
            mobileMenu.style.display = 'block';
        }

        // Toggle aria-expanded attribute for accessibility
        const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true' ? false : true;
        mobileToggle.setAttribute('aria-expanded', isExpanded);
    });
}

// ============================================
// MOBILE DROPDOWN MENUS
// ============================================
document.querySelectorAll('.mobile-dropdown-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var content = this.nextElementSibling;
        if (content.style.display === 'block') {
            content.style.display = 'none';
            this.setAttribute('aria-expanded', 'false');
        } else {
            content.style.display = 'block';
            this.setAttribute('aria-expanded', 'true');
        }
    });
});

// ============================================
// DESKTOP DROPDOWN MENUS
// ============================================
document.querySelectorAll('.dropdown-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        var menu = this.nextElementSibling;
        var isVisible = menu.style.display === 'block';

        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu').forEach(function(m) {
            m.style.display = 'none';
        });

        // Toggle current dropdown
        menu.style.display = isVisible ? 'none' : 'block';
    });
});

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
            menu.style.display = 'none';
        });
    }
});

// ============================================
// SEARCH BUTTON (Placeholder)
// ============================================
if (searchBtn) {
    searchBtn.addEventListener('click', function() {
        alert('Search functionality coming soon!');
    });
}

// ============================================
// CHATBOT TOGGLE
// ============================================
if (window.chatToggle && window.chatContainer) {
    window.chatToggle.addEventListener('click', function() {
        if (window.chatContainer.style.display === 'none' || window.chatContainer.style.display === '') {
            window.chatContainer.style.display = 'block';
            window.chatToggle.setAttribute('aria-expanded', 'true');
        } else {
            window.chatContainer.style.display = 'none';
            window.chatToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

// ============================================
// SMOOTH SCROLL FOR ANCHOR LINKS
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
        var target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

console.log('LISTEC Main.js loaded successfully.');