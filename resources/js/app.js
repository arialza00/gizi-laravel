import './bootstrap';
import '../css/app.css';
import 'datatables.net';
import 'flowbite';

import './bootstrap';   // Laravel default
import Alpine from 'alpinejs';

import $ from 'jquery';
window.$ = $;
window.jQuery = $;

import 'datatables.net-dt';

import Chart from 'chart.js/auto';

document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const openSidebar = document.getElementById("openSidebar");
    const closeSidebar = document.getElementById("closeSidebar");

    if (openSidebar && closeSidebar && sidebar && overlay) {
        openSidebar.addEventListener("click", () => {
            sidebar.classList.remove("-translate-x-full");
            overlay.classList.remove("hidden");
        });

        closeSidebar.addEventListener("click", () => {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });

        overlay.addEventListener("click", () => {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });
    }
});

$(function () {
    console.log("✅ jQuery & DataTables siap");
});

