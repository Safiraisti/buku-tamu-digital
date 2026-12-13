
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil data dari formulir
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $asal = trim($_POST["asal"] ?? "");
    $keperluan = trim($_POST["keperluan"] ?? "");

    // Memeriksa kelengkapan data
    if (
        empty($nama) ||
        empty($email) ||
        empty($asal) ||
        empty($keperluan)
    ) {
        die("Semua kolom wajib diisi. <a href='index.php'>Kembali</a>");
    }

    // Memeriksa format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid. <a href='index.php'>Kembali</a>");
    }

    // Mengamankan data
    $nama = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $asal = htmlspecialchars($asal, ENT_QUOTES, 'UTF-8');
    $keperluan = htmlspecialchars($keperluan, ENT_QUOTES, 'UTF-8');

} else {

    die("Silakan isi formulir terlebih dahulu.
    <a href='index.php'>Kembali</a>");

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu Berhasil Dikirim</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <div class="result-card">

            <div class="success-icon">✓</div>

            <h1>Terima Kasih!</h1>

            <p class="subtitle">
                Data kunjungan Anda berhasil diterima.
            </p>

            <div class="data-box">

                <div class="data-item">
                    <strong>Nama Lengkap</strong>
                    <p><?php echo $nama; ?></p>
                </div>

                <div class="data-item">
                    <strong>Alamat Email</strong>
                    <p><?php echo $email; ?></p>
                </div>

                <div class="data-item">
                    <strong>Asal / Instansi</strong>
                    <p><?php echo $asal; ?></p>
                </div>

                <div class="data-item">
                    <strong>Keperluan Kunjungan</strong>
                    <p><?php echo nl2br($keperluan); ?></p>
                </div>

            </div>

            <a href="index.php" class="back-button">
                Kembali ke Buku Tamu
            </a>

        </div>
    </div>

</body>
</html>
