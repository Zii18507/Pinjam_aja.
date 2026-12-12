<?php
  require_once __DIR__ . '/../service/database.php';

  $query = "
      SELECT 
          bd.id,
          bd.id_user,
          bd.id_barang,
          bd.jumlah,
          bd.jumlah_hari,
          bd.total_harga,
          bd.tgl_dipinjam,
          bd.status,
          b.nama_barang AS nama_barang,
          b.foto_barang AS foto_barang
      FROM barang_dipinjam bd
      LEFT JOIN barang b ON bd.id_barang = b.id
      ORDER BY bd.id DESC
  ";

  $result = mysqli_query($db, $query);

  function format_tgl_indo($datetime) {
      if (!$datetime) return '-';
      $bulan = [
          1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
          'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
      ];
      $ts = strtotime($datetime);
      if (!$ts) return htmlspecialchars($datetime, ENT_QUOTES, 'UTF-8');
      $tgl = date('j', $ts);
      $bln = $bulan[(int)date('n', $ts)];
      $thn = date('Y', $ts);
      return "$tgl $bln $thn";
  }

  function format_rp($angka) {
      return "Rp " . number_format((int)$angka, 0, ',', '.');
  }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>riwayat</title>
    <link rel="stylesheet" href="../css/riwayat.css">
</head>
<body>

    <?php include "../atribut/header.php" ?>

    <h1 class="judul-besar">Riwayat & Status Peminjaman Saya</h1>
    <p class="keterangan">Pantau status perizinan, batas waktu pengembalian, dan ajukan perpanjangan durasi pinjam.</p>

<div class="tabel-riwayat">
    <div class="kepala-tabel">
        <div>Foto & Nama barang</div>
        <div>Tgl Pinjam</div>
        <div>Hari Peminjaman</div>
        <div>Total Biaya</div>
        <div>Status</div>
        <div></div>
    </div>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
                $namaBarang = !empty($row['nama_barang']) ? $row['nama_barang'] : ('Barang #' . (int)$row['id_barang']);
                $fotoBarang = !empty($row['foto_barang']) ? $row['foto_barang'] : '';
                $tglPinjam  = format_tgl_indo($row['tgl_dipinjam'] ?? '');

                $hariPinjam = (int)($row['jumlah_hari'] ?? 0);

                $totalBiaya = format_rp($row['total_harga'] ?? 0);
                $statusRaw  = trim($row['status'] ?? 'Dipinjam');
                $statusLower = strtolower($statusRaw);

                $kelasStatus = 'status-menunggu';
                if (str_contains($statusLower, 'selesai') || str_contains($statusLower, 'kembali')) {
                    $kelasStatus = 'status-selesai';
                }
            ?>
            <div class="baris">
                <div class="foto-dan-nama">
                    <?php if ($fotoBarang !== ''): ?>
                        <img src="<?= htmlspecialchars($fotoBarang, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($namaBarang, ENT_QUOTES, 'UTF-8') ?>" class="foto-barang">
                    <?php else: ?>
                        <div class="foto-barang">*foto barang</div>
                    <?php endif; ?>
                    <div class="nama-barang"><?= htmlspecialchars($namaBarang, ENT_QUOTES, 'UTF-8') ?> (<?= (int)($row['jumlah'] ?? 1) ?> unit)</div>
                </div>
                <div class="tanggal-pinjam"><?= htmlspecialchars($tglPinjam, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="tanggal-kembali"><?= (int)($row['jumlah_hari'] ?? 1) ?> hari</div>
                <div class="total-biaya"><?= htmlspecialchars($totalBiaya, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="status <?= $kelasStatus ?>"><?= htmlspecialchars($statusRaw, ENT_QUOTES, 'UTF-8') ?></div>
                <button class="tombol-tambah">+</button>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="baris">
            <div class="nama-barang">Belum ada data peminjaman.</div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>