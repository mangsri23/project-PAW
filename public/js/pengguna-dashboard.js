document.addEventListener('DOMContentLoaded', () => {
    const dashboard = document.querySelector('.user-dashboard');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const sidebarClose = document.querySelector('[data-sidebar-close]');
    const profileToggle = document.querySelector('[data-profile-toggle]');
    const profileMenu = document.querySelector('[data-profile-menu]');

    if (dashboard && sidebarToggle) {
        const closeSidebar = () => {
            dashboard.classList.remove('sidebar-open');
            sidebarToggle.setAttribute('aria-expanded', 'false');
        };

        sidebarToggle.addEventListener('click', () => {
            const isOpen = dashboard.classList.toggle('sidebar-open');
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
        });

        sidebarClose?.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSidebar();
                if (profileMenu && profileToggle) {
                    profileMenu.hidden = true;
                    profileToggle.setAttribute('aria-expanded', 'false');
                }
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 760) closeSidebar();
        });
    }

    if (profileToggle && profileMenu) {
        profileToggle.addEventListener('click', () => {
            const willOpen = profileMenu.hidden;
            profileMenu.hidden = !willOpen;
            profileToggle.setAttribute('aria-expanded', String(willOpen));
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.profile-wrap')) {
                profileMenu.hidden = true;
                profileToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
