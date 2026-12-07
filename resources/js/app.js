/**
 * Aset frontend Sistem Stok Santai Kawan Kopi.
 * Seluruh library dipasang lokal (tanpa CDN) agar aplikasi tetap tampil normal
 * walaupun koneksi internet di kedai lambat atau terputus.
 */
import '@fontsource/plus-jakarta-sans/400.css';
import '@fontsource/plus-jakarta-sans/500.css';
import '@fontsource/plus-jakarta-sans/600.css';
import '@fontsource/plus-jakarta-sans/700.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';
import 'tom-select/dist/css/tom-select.bootstrap5.min.css';

import * as bootstrap from 'bootstrap';
import DataTable from 'datatables.net-bs5';
import Swal from 'sweetalert2';
import Chart from 'chart.js/auto';
import TomSelect from 'tom-select';

window.bootstrap = bootstrap;
window.Swal = Swal;
window.Chart = Chart;
window.TomSelect = TomSelect;
window.DataTable = DataTable;

const brandColor = '#c2510f';

/** Bahasa Indonesia untuk DataTables. */
const dataTableLanguage = {
    search: 'Cari:',
    searchPlaceholder: 'Ketik kata kunci...',
    lengthMenu: 'Tampilkan _MENU_ data',
    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
    infoEmpty: 'Tidak ada data',
    infoFiltered: '(disaring dari _MAX_ data)',
    zeroRecords: 'Data tidak ditemukan',
    emptyTable: 'Belum ada data',
    paginate: { first: '«', last: '»', next: '›', previous: '‹' },
};

/** Notifikasi singkat di pojok layar (untuk pesan sukses). */
const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true,
});

function initSidebar() {
    const sidebar = document.querySelector('.app-sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const toggle = document.querySelector('[data-sidebar-toggle]');

    if (!sidebar || !toggle) {
        return;
    }

    const close = () => {
        sidebar.classList.remove('show');
        backdrop?.classList.remove('show');
    };

    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('show');
        backdrop?.classList.toggle('show');
    });
    backdrop?.addEventListener('click', close);
}

function initThemeToggle() {
    const button = document.querySelector('[data-theme-toggle]');

    if (!button) {
        return;
    }

    const render = () => {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        button.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        button.setAttribute('title', isDark ? 'Mode terang' : 'Mode gelap');
        button.setAttribute('aria-label', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
    };

    button.addEventListener('click', () => {
        const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('theme', next);
        render();
    });

    render();
}

function initFlashMessages() {
    const flash = document.getElementById('flash-data');

    if (!flash) {
        return;
    }

    if (flash.dataset.success) {
        toast.fire({ icon: 'success', title: flash.dataset.success });
    }

    if (flash.dataset.error) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: flash.dataset.error, confirmButtonColor: brandColor });
    }
}

function initDataTables() {
    document.querySelectorAll('table[data-table]').forEach((table) => {
        new DataTable(table, {
            language: dataTableLanguage,
            pageLength: 10,
            order: [],
            columnDefs: [{ targets: 'no-sort', orderable: false }],
        });
    });
}

function initDeleteConfirmation() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            Swal.fire({
                title: form.dataset.confirm,
                text: form.dataset.confirmText || 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
}

function initTooltips() {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
}

/**
 * Form transaksi barang masuk/keluar:
 * dropdown bahan baku yang bisa dicari, satuan otomatis di kolom jumlah,
 * dan pratinjau stok setelah transaksi sebelum disimpan.
 */
function initStockForm() {
    const form = document.querySelector('form[data-stock-form]');

    if (!form) {
        return;
    }

    const mode = form.dataset.stockForm; // "masuk" atau "keluar"
    const select = form.querySelector('select[name="product_id"]');
    const qtyInput = form.querySelector('input[name="jumlah"]');
    const unitLabel = form.querySelector('[data-unit-label]');
    const preview = form.querySelector('[data-stock-preview]');
    const submitButtons = form.querySelectorAll('button[type="submit"]');

    new TomSelect(select, {
        create: false,
        maxOptions: 200,
        placeholder: 'Ketik nama atau kode bahan baku...',
        render: {
            option: (data, escape) => `<div>
                    <div class="fw-semibold">${escape(data.text)}</div>
                    <div class="option-meta">Sisa stok: ${escape(data.stok ?? '')} ${escape(data.satuan ?? '')}</div>
                </div>`,
            no_results: () => '<div class="no-results">Bahan baku tidak ditemukan</div>',
        },
        onChange: update,
    });

    qtyInput.addEventListener('input', update);

    function update() {
        const option = select.options[select.selectedIndex];

        if (!option || !option.value) {
            unitLabel.textContent = 'satuan';
            preview.innerHTML = '<span class="text-body-secondary">Pilih bahan baku untuk melihat sisa stok.</span>';
            submitButtons.forEach((button) => (button.disabled = false));

            return;
        }

        const stok = Number(option.dataset.stok);
        const minimal = Number(option.dataset.minimal);
        const satuan = option.dataset.satuan;
        const qty = Number(qtyInput.value) || 0;
        const after = mode === 'masuk' ? stok + qty : stok - qty;

        unitLabel.textContent = satuan;

        let status = '';
        let blocked = false;

        if (qty <= 0) {
            status = '';
        } else if (after < 0) {
            status = `<div class="text-danger fw-semibold mt-1"><i class="fas fa-circle-exclamation me-1"></i>Jumlah melebihi sisa stok (${stok} ${satuan}).</div>`;
            blocked = true;
        } else if (after === 0) {
            status = '<div class="text-danger fw-semibold mt-1"><i class="fas fa-triangle-exclamation me-1"></i>Stok akan habis setelah transaksi ini.</div>';
        } else if (after <= minimal) {
            status = `<div class="text-warning-emphasis fw-semibold mt-1"><i class="fas fa-triangle-exclamation me-1"></i>Stok akan di bawah batas minimal (${minimal} ${satuan}).</div>`;
        }

        preview.innerHTML = `
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <span>Sisa stok sekarang: <strong>${stok} ${satuan}</strong></span>
                <span>Setelah transaksi: <strong>${qty > 0 ? after : stok} ${satuan}</strong></span>
            </div>${status}`;

        submitButtons.forEach((button) => (button.disabled = blocked));
    }

    update();
}

/** Grafik tren transaksi 7 hari pada dashboard owner. */
function initTrendChart() {
    const canvas = document.getElementById('trendChart');

    if (!canvas) {
        return;
    }

    const data = JSON.parse(canvas.dataset.chart);
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    const gridColor = isDark ? 'rgba(148,163,184,0.15)' : 'rgba(15,23,42,0.06)';
    const textColor = isDark ? '#94a3b8' : '#64748b';

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                { label: 'Barang Masuk', data: data.masuk, backgroundColor: '#15803d', borderRadius: 4, maxBarThickness: 28 },
                { label: 'Barang Keluar', data: data.keluar, backgroundColor: brandColor, borderRadius: 4, maxBarThickness: 28 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { color: textColor, usePointStyle: true } } },
            scales: {
                x: { grid: { display: false }, ticks: { color: textColor } },
                y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor, precision: 0 } },
            },
        },
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initThemeToggle();
    initFlashMessages();
    initDataTables();
    initDeleteConfirmation();
    initTooltips();
    initStockForm();
    initTrendChart();
});
