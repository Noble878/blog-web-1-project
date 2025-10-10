document.addEventListener('DOMContentLoaded', () => {

    /*===================================
      DASHBOARD SIDEBAR TOGGLE (Mobile)
    ===================================*/
    const sidebar = document.querySelector('aside');
    const showSidebarBtn = document.querySelector('#show_sidebar_btn');
    const hideSidebarBtn = document.querySelector('#hide_sidebar_btn');

    if (sidebar && showSidebarBtn && hideSidebarBtn) {
        // Sidebar transition
        sidebar.style.transition = 'left 0.3s ease';

        const isMobile = () => window.innerWidth <= 1024;

        const initSidebar = () => {
            if (isMobile()) {
                sidebar.style.left = '-100%';
                showSidebarBtn.style.display = 'inline-block';
                hideSidebarBtn.style.display = 'none';
            } else {
                sidebar.style.left = '0';
                showSidebarBtn.style.display = 'none';
                hideSidebarBtn.style.display = 'none';
            }
        }

        const showSidebar = () => {
            sidebar.style.left = '0';
            showSidebarBtn.style.display = 'none';
            hideSidebarBtn.style.display = 'inline-block';
        }

        const hideSidebar = () => {
            sidebar.style.left = '-100%';
            showSidebarBtn.style.display = 'inline-block';
            hideSidebarBtn.style.display = 'none';
        }

        // Initialize sidebar on load and resize
        initSidebar();
        window.addEventListener('resize', initSidebar);

        showSidebarBtn.addEventListener('click', showSidebar);
        hideSidebarBtn.addEventListener('click', hideSidebar);
    }

    /*===================================
      MOBILE NAV MENU TOGGLE
    ===================================*/
    const navItems = document.querySelector('.nav_items');
    const openNavBtn = document.querySelector('#open_nav_btn');
    const closeNavBtn = document.querySelector('#close_nav_btn');

    if (navItems && openNavBtn && closeNavBtn) {

        const isMobile = () => window.innerWidth <= 1024;

        const initNav = () => {
            if (isMobile()) {
                navItems.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                navItems.style.opacity = '0';
                navItems.style.transform = 'translateY(-20px)';
                navItems.style.display = 'none';
                openNavBtn.style.display = 'inline-block';
                closeNavBtn.style.display = 'none';
            } else {
                navItems.style.display = 'flex';
                navItems.style.opacity = '1';
                navItems.style.transform = 'translateY(0)';
                openNavBtn.style.display = 'none';
                closeNavBtn.style.display = 'none';
            }
        }

        const openNav = () => {
            navItems.style.display = 'flex';
            setTimeout(() => {
                navItems.style.opacity = '1';
                navItems.style.transform = 'translateY(0)';
            }, 10);
            openNavBtn.style.display = 'none';
            closeNavBtn.style.display = 'inline-block';
        }

        const closeNav = () => {
            navItems.style.opacity = '0';
            navItems.style.transform = 'translateY(-20px)';
            setTimeout(() => navItems.style.display = 'none', 300);
            openNavBtn.style.display = 'inline-block';
            closeNavBtn.style.display = 'none';
        }

        // Initialize nav on load and resize
        initNav();
        window.addEventListener('resize', initNav);

        openNavBtn.addEventListener('click', openNav);
        closeNavBtn.addEventListener('click', closeNav);
    }

});
