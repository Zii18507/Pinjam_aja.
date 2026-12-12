document.addEventListener("DOMContentLoaded", function () {
    const inputCari = document.querySelector(".sercing, .cari");
    if (!inputCari) return;

    const items = document.querySelectorAll(".produk-grid .card, table tbody tr, .baris-barang");

    inputCari.addEventListener("input", function () {
        const kataKunci = this.value.toLowerCase().trim();

        items.forEach((item) => {
            const teksItem = item.textContent.toLowerCase();
            item.style.display = teksItem.includes(kataKunci) ? "" : "none";
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const inputCari = document.querySelector(".sercing, .cari");
    if (!inputCari) return;

    const items = document.querySelectorAll(".produk-grid .card, table tbody tr, .tabel-barang .baris");

    inputCari.addEventListener("input", function () {
        const kataKunci = this.value.toLowerCase().trim();

        items.forEach((item) => {
            const teksItem = item.textContent.toLowerCase();
            item.style.display = teksItem.includes(kataKunci) ? "" : "none";
        });
    });
});