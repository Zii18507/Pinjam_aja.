document.addEventListener("DOMContentLoaded", function () {
  const itemPhoto = document.getElementById("item-photo");
  const previewFoto = document.getElementById("preview-foto");
  const uploadPlaceholder = document.getElementById("upload-placeholder");

  if (!itemPhoto || !previewFoto || !uploadPlaceholder) return;

  itemPhoto.addEventListener("change", function () {
    const file = this.files[0];
    if (!file) return;

    previewFoto.src = URL.createObjectURL(file);
    previewFoto.style.display = "block";
    uploadPlaceholder.style.display = "none";
  });
});
