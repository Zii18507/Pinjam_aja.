document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("modal-edit");
  const btnBatal = document.getElementById("batal-modal-edit");
  const tombolEdit = document.querySelectorAll(".tombol-edit");

  const inputId = document.getElementById("edit-id");
  const inputNama = document.getElementById("edit-nama");
  const inputKategori = document.getElementById("edit-kategori");
  const inputHarga = document.getElementById("edit-harga");
  const inputStok = document.getElementById("edit-stok");
  const inputDeskripsi = document.getElementById("edit-deskripsi");

  const inputFoto = document.getElementById("item-photo");
  const previewFoto = document.getElementById("preview-foto");
  const uploadPlaceholder = document.getElementById("upload-placeholder");

  function tampilkanPreview(src) {
    if (!previewFoto) return;
    if (src) {
      previewFoto.src = src;
      previewFoto.style.display = "block";
      if (uploadPlaceholder) uploadPlaceholder.style.display = "none";
    } else {
      previewFoto.removeAttribute("src");
      previewFoto.style.display = "none";
      if (uploadPlaceholder) uploadPlaceholder.style.display = "flex";
    }
  }

  tombolEdit.forEach(function (tombol) {
    tombol.addEventListener("click", function (e) {
      e.preventDefault();
      if (!modal) return;

      if (inputId) inputId.value = tombol.dataset.id || "";
      if (inputNama) inputNama.value = tombol.dataset.nama || "";
      if (inputKategori) inputKategori.value = tombol.dataset.kategori || "";
      if (inputHarga) inputHarga.value = tombol.dataset.harga || "";
      if (inputStok) inputStok.value = tombol.dataset.stok || "";
      if (inputDeskripsi) inputDeskripsi.value = tombol.dataset.deskripsi || "";

      if (inputFoto) inputFoto.value = "";
      tampilkanPreview(tombol.dataset.foto || "");

      modal.style.display = "flex";
    });
  });

  if (inputFoto) {
    inputFoto.addEventListener("change", function () {
      const file = this.files && this.files[0];
      if (file) {
        tampilkanPreview(URL.createObjectURL(file));
      }
    });
  }

  if (btnBatal && modal) {
    btnBatal.addEventListener("click", function () {
      modal.style.display = "none";
    });
  }
});