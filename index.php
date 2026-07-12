<?php
$fileCounter = 'txt/log_visitor.txt';

if (file_exists($fileCounter)) {
    $jumlahPengunjung = (int) file_get_contents($fileCounter);
} else {
    $jumlahPengunjung = 0;
}
$jumlahPengunjung++;
file_put_contents($fileCounter, $jumlahPengunjung);

$pesan = '';
$status = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'sukses') {
        $pesan = 'Pendaftaran berhasil! Data Anda telah disimpan.';
        $status = 'success';
    } elseif ($_GET['status'] === 'gagal') {
        $pesan = 'Pendaftaran gagal. Pastikan semua data terisi dengan benar.';
        $status = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduCamp: Pendaftaran Workshop IT</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>EduCamp</h1>
        <p>Pendaftaran Workshop IT</p>

        <nav>
            <a href="#workshop">Kelas Workshop</a>
            <a href="#daftar">Form Daftar</a>
        </nav>
    </header>

    <div class="container">

        <section id="workshop">
            <h2 class="section-title">Kelas Workshop yang Dibuka</h2>

            <div class="workshop-container">

                <div class="card">
                    <div class="card-banner">WEB DEV</div>
                    <div class="card-body">
                        <h3>Web Development Dasar</h3>
                        <p><b>Pemateri:</b> Budi Santoso, S.Kom</p>
                        <p><b>HTM:</b> Rp 50.000</p>
                        <p><b>Materi yang Dipelajari:</b></p>
                        <ul>
                            <li>HTML5 & CSS3 Modern</li>
                            <li>JavaScript DOM</li>
                            <li>Dasar PHP & MySQL</li>
                            <li>Membuat Website Dinamis</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-banner" style="background-color: #dc3545;">CYBERSECURITY</div>
                    <div class="card-body">
                        <h3>Cybersecurity Fundamentals</h3>
                        <p><b>Pemateri:</b> Ahmad Rizky, M.Cs</p>
                        <p><b>HTM:</b> Rp 75.000</p>
                        <p><b>Materi yang Dipelajari:</b></p>
                        <ul>
                            <li>Konsep Keamanan Jaringan</li>
                            <li>Ethical Hacking Dasar</li>
                            <li>Kriptografi</li>
                            <li>Pentest Tools</li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-banner" style="background-color: #28a745;">DATA SCIENCE</div>
                    <div class="card-body">
                        <h3>Data Science &amp; Python</h3>
                        <p><b>Pemateri:</b> Siti Rahayu, M.T</p>
                        <p><b>HTM:</b> Rp 60.000</p>
                        <p><b>Materi yang Dipelajari:</b></p>
                        <ul>
                            <li>Python untuk Data</li>
                            <li>Pandas & NumPy</li>
                            <li>Visualisasi Data</li>
                            <li>Machine Learning Dasar</li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>

        <section id="daftar">
            <h2 class="section-title">Form Pendaftaran Peserta</h2>

            <div class="form-section">

                <?php if ($pesan !== ''): ?>
                    <div class="alert-<?php echo $status === 'success' ? 'success' : 'error'; ?>">
                        <?php echo htmlspecialchars($pesan); ?>
                    </div>
                    <script>
                        if (window.history.replaceState) {
                            window.history.replaceState(null, null, window.location.pathname);
                        }
                    </script>
                <?php endif; ?>

                <form id="form-daftar" name="formDaftar" action="proses_daftar.php" method="POST"
                    onsubmit="return validasiForm();">

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda">
                        <span class="error-msg" id="err-nama"></span>
                    </div>

                    <div class="form-group">
                        <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
                        <input type="text" id="nim" name="nim" placeholder="Masukkan NIM 9 digit">
                        <span class="error-msg" id="err-nim"></span>
                    </div>

                    <div class="form-group">
                        <label for="kelas">Pilihan Kelas Workshop</label>
                        <select id="kelas" name="kelas">
                            <option value="">-- Pilih Kelas --</option>
                            <option value="Web Development Dasar">Web Development Dasar</option>
                            <option value="Cybersecurity Fundamentals">Cybersecurity Fundamentals</option>
                            <option value="Data Science & Python">Data Science &amp; Python</option>
                        </select>
                        <span class="error-msg" id="err-kelas"></span>
                    </div>

                    <div class="form-group">
                        <label for="motivasi">Motivasi Mengikuti Kelas</label>
                        <textarea id="motivasi" name="motivasi"
                            placeholder="Tuliskan motivasi Anda (minimal 20 karakter)"></textarea>
                        <span class="error-msg" id="err-motivasi"></span>
                    </div>

                    <button type="submit" class="btn-submit">Daftar Sekarang</button>

                </form>
            </div>
        </section>

    </div>

    <footer>
        <p>Total Pengunjung Website: <span><?php echo $jumlahPengunjung; ?></span> orang</p>
        <p style="margin-top:5px; font-size:12px;">&copy; 2026 EduCamp - Himpunan Mahasiswa Informatika UAD</p>
    </footer>

    <script src="script.js"></script>

</body>

</html>