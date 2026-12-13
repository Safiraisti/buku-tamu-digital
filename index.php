
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <div class="form-card">

            <div class="header">
                <div class="icon">📖</div>
                <h1>Buku Tamu Digital</h1>
                <p>Selamat Datang! Silakan isi data kunjungan Anda.</p>
            </div>

            <form action="proses.php" method="POST">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Masukkan alamat email"
                           required>
                </div>

                <div class="form-group">
                    <label for="asal">Asal / Instansi</label>
                    <input type="text"
                           id="asal"
                           name="asal"
                           placeholder="Masukkan asal atau instansi"
                           required>
                </div>

                <div class="form-group">
                    <label for="keperluan">Keperluan Kunjungan</label>
                    <textarea id="keperluan"
                              name="keperluan"
                              rows="4"
                              placeholder="Tuliskan keperluan kunjungan Anda..."
                              required></textarea>
                </div>

                <button type="submit">Kirim Data Tamu</button>

            </form>

            <p class="footer">
                Terima kasih telah berkunjung ❤️
            </p>

        </div>
    </div>

</body>
</html>
