const angkaInputs = document.querySelectorAll('input[name="harga"], input[name="stok"], input[name="nik"]');

angkaInputs.forEach((input) => {
  input.addEventListener("keydown", (e) => {
    if (["e", "E", "+", "-", "."].includes(e.key)) {
      e.preventDefault();
    }
  });

  input.addEventListener("input", () => {
    input.value = input.value.replace(/[^0-9]/g, "");
  });
});