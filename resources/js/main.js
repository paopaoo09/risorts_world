import './bootstrap';
import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    const track = document.querySelector('[data-gallery-track]');
    const previous = document.querySelector('[data-gallery-prev]');
    const next = document.querySelector('[data-gallery-next]');

    if (track && previous && next) {
        const scrollGallery = (direction) => {
            track.scrollBy({
                left: direction * track.clientWidth * 0.72,
                behavior: 'smooth',
            });
        };

        previous.addEventListener('click', () => scrollGallery(-1));
        next.addEventListener('click', () => scrollGallery(1));
    }

    const searchForm = document.querySelector('.landing-search');
    const checkIn = searchForm?.querySelector('[name="check_in"]');
    const checkOut = searchForm?.querySelector('[name="check_out"]');

    if (checkIn && checkOut) {
        const syncCheckOutMinimum = () => {
            if (!checkIn.value) {
                return;
            }

            const [year, month, day] = checkIn.value.split('-').map(Number);
            const nextDay = new Date(Date.UTC(year, month - 1, day + 1)).toISOString().slice(0, 10);
            checkOut.min = nextDay;

            if (checkOut.value && checkOut.value < nextDay) {
                checkOut.value = '';
            }
        };

        checkIn.addEventListener('change', syncCheckOutMinimum);
        syncCheckOutMinimum();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const topbarMenuToggle = document.getElementById('adminMenuToggle');
    const sidebarMenuToggle = document.getElementById('adminSidebarMenuToggle');
    const sidebar = document.getElementById('adminSidebar');
    const shell = document.querySelector('.admin-shell');

    if (topbarMenuToggle && sidebarMenuToggle && sidebar && shell) {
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
    }

    const employeeMenuToggle = document.getElementById('employeeMenuToggle');
    const employeeSidebarMenuToggle = document.getElementById('employeeSidebarMenuToggle');
    const employeeSidebar = document.getElementById('employeeSidebar');
    const employeeShell = document.querySelector('.employee-shell');

    if (employeeMenuToggle && employeeSidebarMenuToggle && employeeSidebar && employeeShell) {
        const toggleEmployeeNavigation = () => {
            if (window.matchMedia('(min-width: 992px)').matches) {
                const isCollapsed = employeeShell.classList.toggle('admin-sidebar-collapsed');
                employeeMenuToggle.setAttribute('aria-expanded', String(!isCollapsed));
                employeeSidebarMenuToggle.setAttribute('aria-expanded', String(!isCollapsed));
                employeeMenuToggle.setAttribute(
                    'aria-label',
                    isCollapsed ? 'Open employee navigation' : 'Close employee navigation',
                );
                return;
            }

            bootstrap.Offcanvas.getOrCreateInstance(employeeSidebar).toggle();
        };

        employeeMenuToggle.addEventListener('click', toggleEmployeeNavigation);
        employeeSidebarMenuToggle.addEventListener('click', toggleEmployeeNavigation);

        employeeSidebar.addEventListener('shown.bs.offcanvas', () => {
            employeeMenuToggle.setAttribute('aria-expanded', 'true');
            employeeSidebarMenuToggle.setAttribute('aria-expanded', 'true');
        });

        employeeSidebar.addEventListener('hidden.bs.offcanvas', () => {
            employeeMenuToggle.setAttribute('aria-expanded', 'false');
            employeeSidebarMenuToggle.setAttribute('aria-expanded', 'false');
        });
    }
});
