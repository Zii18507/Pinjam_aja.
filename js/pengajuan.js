document.addEventListener("DOMContentLoaded", function () {
    const popup = document.getElementById("popupPinjam");
    const tutupBtn = document.getElementById("tutupPopup");
    const tombolBuka = document.querySelectorAll(".btn-buka-popup");

    const inputId = document.getElementById("popupIdBarang");
    const fotoEl = document.getElementById("popupFoto");
    const namaEl = document.getElementById("popupNamaBarang");
    const stokEl = document.getElementById("popupStokInfo");
    const hargaEl = document.getElementById("popupHargaInfo");
    const inputJumlah = document.getElementById("jumlahBarang");
    const inputHari = document.getElementById("jumlahHari");
    const totalEl = document.getElementById("popupTotalHarga");

    let hargaSatuan = 0;

    function formatRupiah(angka) {
        return "Rp " + Number(angka || 0).toLocaleString("id-ID");
    }

    function hitungTotal() {
        const hari = Math.max(0, parseInt(inputHari.value || "0", 10));

        const jumlah = Math.max(0, parseInt(inputJumlah.value || "0", 10));
        const total = hargaSatuan * jumlah * hari;
        totalEl.textContent = formatRupiah(total);
    }

    tombolBuka.forEach((btn) => {
        btn.addEventListener("click", function () {
            const stok = parseInt(this.dataset.stok || "0", 10);
            hargaSatuan = parseInt(this.dataset.harga || "0", 10);

            inputId.value = this.dataset.id || "";
            document.getElementById("popupInputNama").value = this.dataset.nama || "";
            document.getElementById("popupInputHarga").value = hargaSatuan;
            fotoEl.src = this.dataset.foto || "";
            fotoEl.alt = this.dataset.nama || "Foto barang";
            namaEl.textContent = this.dataset.nama || "";
            stokEl.textContent = "Stok tersedia: " + stok + " Unit";
            hargaEl.textContent = "Harga: " + formatRupiah(hargaSatuan) + " / hari";

            inputJumlah.value = stok > 0 ? 1 : 0;
            inputJumlah.max = stok > 0 ? stok : 1;
            inputHari.value = 1;

            hitungTotal();

            popup.classList.add("aktif");
            popup.setAttribute("aria-hidden", "false");
        });
    });

    inputJumlah.addEventListener("input", hitungTotal);
    inputHari.addEventListener("input", hitungTotal);

    function tutupPopup() {
        popup.classList.remove("aktif");
        popup.setAttribute("aria-hidden", "true");
    }

    tutupBtn.addEventListener("click", tutupPopup);

    popup.addEventListener("click", function (e) {
        if (e.target === popup) {
            tutupPopup();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && popup.classList.contains("aktif")) {
            tutupPopup();
        }
    });
});