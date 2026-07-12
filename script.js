function validasiForm() {
    var valid = true;

    var nama = document.formDaftar.nama.value;
    var nim = document.formDaftar.nim.value;
    var kelas = document.formDaftar.kelas.value;
    var motivasi = document.formDaftar.motivasi.value;

    var errNama = document.getElementById('err-nama');
    var errNim = document.getElementById('err-nim');
    var errKelas = document.getElementById('err-kelas');
    var errMotivasi = document.getElementById('err-motivasi');

    errNama.style.display = 'none';
    errNim.style.display = 'none';
    errKelas.style.display = 'none';
    errMotivasi.style.display = 'none';

    if (nama == "") {
        errNama.innerHTML = "Nama lengkap tidak boleh kosong.";
        errNama.style.display = "block";
        valid = false;
    }

    if (nim == "") {
        errNim.innerHTML = "NIM tidak boleh kosong.";
        errNim.style.display = "block";
        valid = false;
    } else if (isNaN(nim) || nim.length != 10) {
        errNim.innerHTML = "NIM harus berupa angka tepat 10 digit.";
        errNim.style.display = "block";
        valid = false;
    }

    if (kelas == "") {
        errKelas.innerHTML = "Pilih kelas workshop terlebih dahulu.";
        errKelas.style.display = "block";
        valid = false;
    }

    if (motivasi == "") {
        errMotivasi.innerHTML = "Motivasi tidak boleh kosong.";
        errMotivasi.style.display = "block";
        valid = false;
    } else if (motivasi.length < 20) {
        errMotivasi.innerHTML = "Motivasi minimal 20 karakter. Sekarang: " + motivasi.length + " karakter.";
        errMotivasi.style.display = "block";
        valid = false;
    }

    return valid;
}
