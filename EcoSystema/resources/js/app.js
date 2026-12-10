import * as bootstrap from 'bootstrap';
import DataTable from 'datatables.net-bs5';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    // Inisialisasi tabel interaktif DataTables pada elemen .js-datatable
    document.querySelectorAll('.js-datatable').forEach((table) => {
        new DataTable(table, {
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ baris',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                paginate: {
                    previous: 'Sebelumnya',
                    next: 'Berikutnya',
                },
                zeroRecords: 'Data tidak ditemukan',
            },
        });
    });

    // Efek 3D tilt, kilau spekular, dan flip kartu 180 derajat pada produk marketplace
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReduced) {
        document.querySelectorAll('.js-tilt-3d').forEach((stage) => {
            const target = stage.querySelector('.product-3d-tilt') || stage;
            const maxTilt = parseFloat(stage.dataset.maxTilt || '10');

            stage.addEventListener('mousemove', (e) => {
                if (stage.classList.contains('is-flipped')) {
                    target.style.transform = 'rotateX(0deg) rotateY(0deg)';
                    return;
                }
                const rect = stage.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width;
                const py = (e.clientY - rect.top) / rect.height;
                const rx = (0.5 - py) * maxTilt * 2;
                const ry = (px - 0.5) * maxTilt * 2;

                target.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) scale3d(1.02, 1.02, 1.02)`;
                stage.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
                stage.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
            });

            stage.addEventListener('mouseleave', () => {
                target.style.transform = 'rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
            });
        });
    }

    // Handler tombol balik kartu produk (.js-flip-card)
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.js-flip-card');
        if (!btn) return;
        e.preventDefault();
        e.stopPropagation();
        const stage = btn.closest('.product-3d-stage');
        if (!stage) return;
        const tilt = stage.querySelector('.product-3d-tilt');
        if (tilt) tilt.style.transform = 'rotateX(0deg) rotateY(0deg)';
        stage.classList.toggle('is-flipped');
    });
});
