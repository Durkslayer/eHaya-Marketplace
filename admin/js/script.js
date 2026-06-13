document.addEventListener('DOMContentLoaded', function () {
    // simple admin page UI behavior: hide flash messages after 5 seconds
    const flash = document.querySelector('.flash-message');
    if (flash) {
        setTimeout(() => flash.style.display = 'none', 5000);
    }

    // It affects the mobile menu functionality, allowing users to open and close the sidebar menu with an overlay for better user experience on smaller screens.
    const menuBtn = document.querySelector('.menu-toggle');
    const sidebar = document.getElementById('sidebarMenu');
    const overlay = document.getElementById('sidebarOverlay');
    const closeBtn = document.querySelector('.sidebar-close');

    function toggleMenu() {
        if (!sidebar) return;
        const isOpen = sidebar.classList.contains('open');
        
        if (isOpen) {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = '';
            menuBtn.setAttribute('aria-expanded', 'false');
        } else {
            sidebar.classList.add('open');
            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';
            menuBtn.setAttribute('aria-expanded', 'true');
        }
    }

    if (menuBtn) menuBtn.addEventListener('click', toggleMenu);
    if (closeBtn) closeBtn.addEventListener('click', toggleMenu);
    if (overlay) overlay.addEventListener('click', toggleMenu);

    // The menu closes when clicking links in the sidebar, improving navigation flow on mobile devices.
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', toggleMenu);
    });

    // Here the menu automatically closes when the window is resized to a width greater than 768 pixels, ensuring that the desktop layout is maintained and the mobile menu does not interfere with the user experience on larger screens.
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768 && sidebar && sidebar.classList.contains('open')) {
            toggleMenu();
        }
    });
});
