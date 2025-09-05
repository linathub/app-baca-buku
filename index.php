<?php
require "konek.php";

$belum_selesai = mysqli_query($conn, "SELECT * FROM buku WHERE status='belum selesai'");
$selesai_baca = mysqli_query($conn, "SELECT * FROM buku WHERE status='selesai baca'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Books App</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <h2>Books App</h2>
  <div class="form-container">
    <form action="tambah.php" method="POST">
      <input type="text" name="judul_buku" placeholder="Judul Buku" required>
      <input type="text" name="penerbit_buku" placeholder="Penulis Buku" required>
      <input type="number" name="tahun_terbit" placeholder="Tahun Terbit" required>
      <button type="submit" class="btn-add">Tambah</button>
    </form>
  </div>

  <div class="list-container">
    <div class="list">
      <h3>Belum Selesai Baca</h3>
      <?php while($row = mysqli_fetch_assoc($belum_selesai)) : ?>
        <div class="book-item">
          <p><b>Judul: </b><?= $row['judul_buku']?></p>
          <p><b>Penulis: </b><?= $row['penerbit_buku']?></p>
          <p><b>Tahun: </b><?= $row['tahun_terbit']?></p>
          <a href="selesai.php?id_buku=<?= $row['id_buku']?>" class="btn-finish">Selesai Baca</a>
          <a href="hapus.php?id_buku=<?= $row['id_buku']?>" class="btn-delete" onclick="return confirm('Hapus buku ini?')">Hapus</a>
        </div>
      <?php endwhile; ?>
    </div>

    <div class="list">
      <h3>Selesai Baca</h3>
      <?php while($row = mysqli_fetch_assoc($selesai_baca)) : ?>
        <div class="book-item">
          <p><b>Judul: </b><?= $row['judul_buku']?></p>
          <p><b>Penulis: </b><?= $row['penerbit_buku']?></p>
          <p><b>Tahun :</b><?= $row['tahun_terbit']?></p>
          <a href="hapus.php?id_buku=<?= $row['id_buku']?>" class="btn-delete" onclick="return confirm('Hapus buku ini?')">Hapus</a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

</body>
</html>
