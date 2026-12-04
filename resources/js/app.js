
import Sortable from 'sortablejs';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('appShell', () => ({
    jadwalOpen: false,
    catatanOpen: false,
    ready: false,

    init() {
        try {
            this.jadwalOpen = localStorage.getItem('eduflow-jadwal') === '1';
            this.catatanOpen = localStorage.getItem('eduflow-catatan') === '1';
        } catch (e) {}

        // Di HP panel menutupi layar, jadi cukup satu yang terbuka
        if (window.innerWidth < 768 && this.jadwalOpen) {
            this.catatanOpen = false;
        }

        delete document.documentElement.dataset.jadwal;
        delete document.documentElement.dataset.catatan;

        this.$watch('jadwalOpen', (v) => {
            try { localStorage.setItem('eduflow-jadwal', v ? '1' : '0'); } catch (e) {}
        });
        this.$watch('catatanOpen', (v) => {
            try { localStorage.setItem('eduflow-catatan', v ? '1' : '0'); } catch (e) {}
        });

        // Animasi baru dinyalakan setelah tampilan pertama selesai
        requestAnimationFrame(() => requestAnimationFrame(() => (this.ready = true)));
    },
}));

Alpine.start();

// Kartu kanban bisa digeser antar kolom
document.addEventListener('DOMContentLoaded', () => {
    const daftar = document.querySelectorAll('.ws-list-body[data-kolom]');
    if (daftar.length === 0) return;

    const token = document.querySelector('meta[name="csrf-token"]').content;

    daftar.forEach((el) => {
        new Sortable(el, {
            group: 'kanban',
            sort: false,
            animation: 180,
            draggable: '.ws-item',
            ghostClass: 'ws-ghost',
            chosenClass: 'ws-chosen',
            delay: 120,
            delayOnTouchOnly: true,
            onEnd: async (evt) => {
                const kartu = evt.item;
                const kolomBaru = evt.to.dataset.kolom;

                if (kolomBaru === evt.from.dataset.kolom) return;

                try {
                    const res = await fetch(kartu.dataset.moveUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token,
                        },
                        body: JSON.stringify({ kolom: kolomBaru }),
                    });

                    if (!res.ok) throw new Error('gagal');

                    // Muat ulang supaya angka kolom, tombol panah, dan Jadwal ikut terbarui
                    window.location.reload();
                } catch (e) {
                    evt.from.insertBefore(kartu, evt.from.children[evt.oldIndex] || null);
                    alert('Kartu gagal dipindahkan. Coba lagi.');
                }
            },
        });
    });
});