document.addEventListener('DOMContentLoaded', function () {
    // Page behavior which hides flash messages after a short time
    const flash = document.querySelector('.flash-message');
    if (flash) {
        setTimeout(() => flash.style.display = 'none', 5000);
    }

    // Mobile menu functionality
    const menuBtn = document.querySelector('.menu-toggle');
    const sidebar = document.getElementById('sidebarMenu');
    const overlay = document.getElementById('sidebarOverlay');
    const closeBtn = document.querySelector('.sidebar-close');

    function toggleMenu() {
        if (!sidebar) return;
        // open or close the mobile sidebar menu with overlay and accessibility state
        const isOpen = sidebar.classList.contains('open');
        
        if (isOpen) {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            sidebar.hidden = true;
            overlay.hidden = true;
            document.body.style.overflow = '';
            menuBtn.setAttribute('aria-expanded', 'false');
        } else {
            sidebar.classList.add('open');
            overlay.classList.add('open');
            sidebar.hidden = false;
            overlay.hidden = false;
            document.body.style.overflow = 'hidden';
            menuBtn.setAttribute('aria-expanded', 'true');
        }
    }

    if (menuBtn) menuBtn.addEventListener('click', toggleMenu);
    if (closeBtn) closeBtn.addEventListener('click', toggleMenu);
    if (overlay) overlay.addEventListener('click', toggleMenu);

    // This closes the menu when clicking links
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', toggleMenu);
    });

    // This closes the menu when window resizes
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768 && sidebar && sidebar.classList.contains('open')) {
            toggleMenu();
        }
    });
});

