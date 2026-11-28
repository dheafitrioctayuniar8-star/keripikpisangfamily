import './bootstrap';
import Chart from 'chart.js/auto';

window.Chart = Chart;

const sidebar = document.querySelector('#sidebar');
const sidebarOverlay = document.querySelector('#sidebar-overlay');
const sidebarOpen = document.querySelector('#sidebar-open');
const sidebarClose = document.querySelector('#sidebar-close');

function openSidebar() {
    if (!sidebar || !sidebarOverlay || !sidebarOpen) return;

    sidebar.classList.remove('-translate-x-full');
    sidebarOverlay.classList.remove('hidden');
    sidebarOpen.setAttribute('aria-expanded', 'true');
}

function closeSidebar() {
    if (!sidebar || !sidebarOverlay || !sidebarOpen) return;

    sidebar.classList.add('-translate-x-full');
    sidebarOverlay.classList.add('hidden');
    sidebarOpen.setAttribute('aria-expanded', 'false');
}

sidebarOpen?.addEventListener('click', openSidebar);
sidebarClose?.addEventListener('click', closeSidebar);
sidebarOverlay?.addEventListener('click', closeSidebar);

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeSidebar();
});

document.querySelectorAll('#sidebar a').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.matchMedia('(max-width: 767px)').matches) closeSidebar();
    });
});
