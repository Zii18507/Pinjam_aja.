document.addEventListener("DOMContentLoaded", function () {
    const inputPassword = document.getElementById("Password");
    const tombolMata = document.getElementById("toggleMata");

    if (inputPassword && tombolMata) {
        tombolMata.addEventListener("click", function () {
            const isHidden = inputPassword.type === "password";
            inputPassword.type = isHidden ? "text" : "password";
            tombolMata.src = isHidden
                ? "../assets/mata.png"
                : "../assets/mataCoret.png";
        });
    }
});