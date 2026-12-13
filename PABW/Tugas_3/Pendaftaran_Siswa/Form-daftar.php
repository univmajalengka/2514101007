
<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa Baru</title>
</head>
<body>

    <header>
        <h3>Formulir Pendaftaran Siswa Baru</h3>
    </header>

    <form action="Proses-pendaftaran-2.php" method="POST">

        <fieldset>

            <p>
                <label for="nama">Nama:</label>
                <input type="text" name="nama" id="nama"
                       placeholder="Nama lengkap" required>
            </p>

            <p>
                <label for="alamat">Alamat:</label>
                <textarea name="alamat" id="alamat" required></textarea>
            </p>

            <p>
                <label>Jenis Kelamin:</label>
                <label>
                    <input type="radio" name="jenis_kelamin"
                    value="laki-laki" required>
                    Laki-laki
                </label>

                <label>
                    <input type="radio" name="jenis_kelamin"
                    value="perempuan">
                    Perempuan
                </label>
            </p>

            <p>
                <label for="agama">Agama:</label>
                <select name="agama" id="agama" required>
                    <option value="">Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Atheis">Atheis</option>
                </select>
            </p>

            <p>
                <label for="sekolah_asal">Sekolah Asal:</label>
                <input type="text" name="sekolah_asal"
                id="sekolah_asal"
                placeholder="Nama sekolah" required>
            </p>

            <p>
                <input type="submit" value="Daftar" name="daftar">
            </p>

        </fieldset>

    </form>

</body>
</html>
