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

const elemenSapaan = document.getElementById("sapaan");
if (elemenSapaan) {
    elemenSapaan.textContent = sapaan;
}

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

//============== transaksi.php ===============
// Mengambil elemen HTML
const daftarObat = document.querySelector("#daftar-obat tbody");
const tombolTambah = document.getElementById("tambah-item");
const totalTransaksi = document.getElementById("total-transaksi");
const inputBayar = document.querySelector('input[name="bayar"]');
const teksKembalian = document.getElementById("kembalian");

// Menghitung transaksi
function hitungTransaksi() {
    let total = 0;

    const semuaBaris = document.querySelectorAll(".item-transaksi");

    semuaBaris.forEach(function(baris) {
        const obat = baris.querySelector("select");
        const jumlah = baris.querySelector(".jumlah");
        const subtotal = baris.querySelector(".subtotal");

        const harga = Number(obat.options[obat.selectedIndex].getAttribute("data-harga")) || 0;
        const stok = Number(obat.options[obat.selectedIndex].getAttribute("data-stok")) || 0;

        let qty = Number(jumlah.value) || 0;

        if (qty > stok && obat.value != "") {
            alert("Stok obat tidak mencukupi!");
            qty = stok;
            jumlah.value = stok;
        }

        let hasil = harga * qty;

        subtotal.textContent = "Rp " + hasil;
        total = total + hasil;
    });

    totalTransaksi.textContent = "Rp " + total;

    let bayar = Number(inputBayar.value) || 0;
    let kembali = bayar - total;

    if (inputBayar.value == "") {
        teksKembalian.textContent = "Rp 0";
    } else if (kembali < 0) {
        teksKembalian.textContent = "Uang kurang Rp " + Math.abs(kembali);
    } else {
        teksKembalian.textContent = "Rp " + kembali;
    }
}

// Menghitung saat obat, jumlah, atau pembayaran berubah
daftarObat.addEventListener("change", hitungTransaksi);
daftarObat.addEventListener("input", hitungTransaksi);
inputBayar.addEventListener("input", hitungTransaksi);

// Menambah baris obat
tombolTambah.addEventListener("click", function() {
    const baris = document.querySelector(".item-transaksi").cloneNode(true);

    baris.querySelector("select").value = "";
    baris.querySelector(".jumlah").value = 1;
    baris.querySelector(".subtotal").textContent = "Rp 0";

    daftarObat.appendChild(baris);
});

// Menghapus baris obat
daftarObat.addEventListener("click", function(e) {
    if (e.target.classList.contains("hapus-item")) {
        const semuaBaris = document.querySelectorAll(".item-transaksi");

        if (semuaBaris.length > 1) {
            e.target.closest(".item-transaksi").remove();
            hitungTransaksi();
        } else {
            alert("Minimal harus ada 1 obat!");
        }
    }
});
