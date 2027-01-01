//============== index.php ===============
const jam = new Date().getHours();
let sapaan;

if (jam >= 5 && jam < 11) {
    sapaan = "Selamat Pagi,";
} else if (jam >= 11 && jam < 15) {
    sapaan = "Selamat Siang,";
} else if (jam >= 15 && jam < 18) {
    sapaan = "Selamat Sore,";
} else {
    sapaan = "Selamat Malam,";
}

document.getElementById("sapaan").textContent = sapaan;

//============== riwayat.php ===============
const cariRiwayat = document.getElementById("cariRiwayat");

function saringRiwayat() {
    const kata = cariRiwayat.value.toLowerCase();
    const semuaKartu = document.querySelectorAll(".kartu-transaksi");
    let adaHasil = false;

    semuaKartu.forEach(function (kartu) {
        const cocok = kartu.textContent.toLowerCase().includes(kata);
        kartu.style.display = cocok ? "" : "none";
        if (cocok) {
            adaHasil = true;
        }
    });

    document.getElementById("kosongRiwayat").hidden = adaHasil;
}

if (cariRiwayat) {
    cariRiwayat.addEventListener("input", saringRiwayat);
    document.getElementById("tombolCari").addEventListener("click", saringRiwayat);
}

//============== detail_transaksi.php ===============
const bannerSukses = document.querySelector(".banner-sukses");

if (bannerSukses) {
    setTimeout(function () {
        bannerSukses.style.display = "none";
    }, 4000);

    const alamat = new URL(window.location);
    alamat.searchParams.delete("status");
    window.history.replaceState({}, "", alamat);
}