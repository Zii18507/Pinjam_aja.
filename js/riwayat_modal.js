document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalPerpanjang');
    const namaEl = document.getElementById('modalNamaBarang');
    const hariEl = document.getElementById('modalHariLama');
    const idInput = document.getElementById('modalIdPinjam');
    const tutupBtn = document.getElementById('tutupModal');
    const inputNama = document.getElementById('modalInputNamaBarang');

    if (!modal || !namaEl || !hariEl || !idInput || !tutupBtn) {
        return;
    }

    function bukaModal(btn) {
        if (inputNama) {
            inputNama.value = btn.dataset.nama || '';
        }
        idInput.value = btn.dataset.id || '';
        namaEl.textContent = btn.dataset.nama || '-';
        hariEl.textContent = btn.dataset.hari || '0';
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function tutupModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.tombol-tambah[data-id]').forEach((btn) => {
        btn.addEventListener('click', () => bukaModal(btn));
    });

    tutupBtn.addEventListener('click', tutupModal);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            tutupModal();
        }
    });
});