import './bootstrap';
import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    const topbarMenuToggle = document.getElementById('adminMenuToggle');
    const sidebarMenuToggle = document.getElementById('adminSidebarMenuToggle');
    const sidebar = document.getElementById('adminSidebar');
    const shell = document.querySelector('.admin-shell');

    if (!topbarMenuToggle || !sidebarMenuToggle || !sidebar || !shell) {
        return;
    }

    const toggleNavigation = () => {
        if (window.matchMedia('(min-width: 992px)').matches) {
            const isCollapsed = shell.classList.toggle('admin-sidebar-collapsed');
            topbarMenuToggle.setAttribute('aria-expanded', String(!isCollapsed));
            sidebarMenuToggle.setAttribute('aria-expanded', String(!isCollapsed));
            topbarMenuToggle.setAttribute(
                'aria-label',
                isCollapsed ? 'Open admin navigation' : 'Close admin navigation',
            );
            return;
        }

        bootstrap.Offcanvas.getOrCreateInstance(sidebar).toggle();
    };

    topbarMenuToggle.addEventListener('click', toggleNavigation);
    sidebarMenuToggle.addEventListener('click', toggleNavigation);

    sidebar.addEventListener('shown.bs.offcanvas', () => {
        topbarMenuToggle.setAttribute('aria-expanded', 'true');
        sidebarMenuToggle.setAttribute('aria-expanded', 'true');
    });

    sidebar.addEventListener('hidden.bs.offcanvas', () => {
        topbarMenuToggle.setAttribute('aria-expanded', 'false');
        sidebarMenuToggle.setAttribute('aria-expanded', 'false');
    });
});
