
<?php
include 'include/koneksi.php';

// Mengambil seluruh data pemesanan
$query = mysqli_query($koneksi, "
    SELECT
        pemesanan.*,
        paket_wisata.nama_paket,
        paket_wisata.harga
    FROM pemesanan
    INNER JOIN paket_wisata
        ON pemesanan.paket_id = paket_wisata.id
    ORDER BY pemesanan.id DESC
");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pesanan - Explore Majalengka</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .data-section {
            background: #f3f8f5;
            min-height: 650px;
            padding: 60px 20px;
        }

        .data-container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .data-container h1 {
            color: #155b40;
            text-align: center;
            margin-bottom: 10px;
        }

        .data-container > p {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .pesanan-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .pesanan-table th {
            background: #21865b;
            color: white;
            padding: 14px 10px;
        }

        .pesanan-table td {
            padding: 13px 10px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .pesanan-table tr:hover {
            background: #f5faf7;
        }

        .edit-btn,
        .hapus-btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            margin: 2px;
        }

        .edit-btn {
            background: #e9a33b;
        }

        .hapus-btn {
            background: #e53935;
        }

        .tambah-btn {
            display: inline-block;
            background: #21865b;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 7px;
            margin-bottom: 25px;
        }

        .status {
            background: #d9f3e4;
            color: #155b40;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
            text-align: center;
        }

        @media(max-width: 600px) {
            .data-container {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<header>
    <nav class="navbar">

        <h2>Explore<span>Majalengka.</span></h2>

        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="index.php#wisata">Paket Wisata</a></li>
            <li><a href="pemesanan.php">Pemesanan</a></li>
            <li><a href="data_pesanan.php">Data Pesanan</a></li>
        </ul>

    </nav>
</header>


<!-- DATA PESANAN -->
<section class="data-section">

    <div class="data-container">

        <h1>Data Pemesanan Wisata</h1>

        <p>
            Daftar seluruh pemesanan paket wisata
            Explore Majalengka.
        </p>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'berhasil'): ?>

            <div class="status">
                Pemesanan berhasil disimpan!
            </div>

        <?php elseif (isset($_GET['status']) && $_GET['status'] == 'dihapus'): ?>

            <div class="status">
                Data pesanan berhasil dihapus!
            </div>

        <?php elseif (isset($_GET['status']) && $_GET['status'] == 'diubah'): ?>

            <div class="status">
                Data pesanan berhasil diperbarui!
            </div>

        <?php endif; ?>


        <a href="pemesanan.php" class="tambah-btn">
            + Tambah Pemesanan
        </a>


        <table class="pesanan-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemesan</th>
                    <th>Nomor HP</th>
                    <th>Paket Wisata</th>
                    <th>Tanggal</th>
                    <th>Peserta</th>
                    <th>Harga/Peserta</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($query)): ?>

                        <tr>

                            <td><?php echo $no++; ?></td>

                            <td><?php echo e($data['nama_pemesan']); ?></td>

                            <td><?php echo e($data['no_hp']); ?></td>

                            <td><?php echo e($data['nama_paket']); ?></td>

                            <td>
                                <?php
                                echo date(
                                    'd-m-Y',
                                    strtotime($data['tanggal'])
                                );
                                ?>
                            </td>

                            <td><?php echo (int)$data['jumlah_peserta']; ?></td>

                            <td>
                                Rp <?php echo number_format(
                                    $data['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>

                            <td><?php echo e($data['catatan']); ?></td>

                            <td>
                                <a
                                    href="edit_pesanan.php?id=<?php echo (int)$data['id']; ?>"
                                    class="edit-btn"
                                >
                                    Edit
                                </a>

                                <a
                                    href="hapus_pesanan.php?id=<?php echo (int)$data['id']; ?>"
                                    class="hapus-btn"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')"
                                >
                                    Hapus
                                </a>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9">
                            Belum ada data pemesanan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


<!-- FOOTER -->
<footer>

    <h3>Explore Majalengka</h3>

    <p>
        Jelajahi keindahan wisata Kabupaten Majalengka.
    </p>

    <p>
        &copy; 2026 Explore Majalengka. All Rights Reserved.
    </p>

</footer>

</body>
</html>
