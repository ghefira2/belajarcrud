<?php
include 'config.php';
$data = mysqli_query($koneksi, "SELECT * FROM tbsiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Riwayat Data</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="index.php" class="back">← Kembali ke Input</a>

<div class="table-box">
  <h2>Riwayat Data Siswa</h2>

  <?php if(mysqli_num_rows($data) > 0){ ?>
  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Kelas</th>
      <th>No HP</th>
      <th>Alamat</th>
      <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $d['nama'] ?></td>
      <td><?= $d['kelas'] ?></td>
      <td><?= $d['nohp'] ?></td>
      <td><?= $d['alamat'] ?></td>
      <td class="action">
        <a href="edit.php?id=<?= $d['id'] ?>" class="edit">Edit</a>
        <a href="hapus.php?id=<?= $d['id'] ?>" 
           class="hapus"
           onclick="return confirm('Yakin hapus data ini?')">
           Hapus
        </a>
      </td>
    </tr>
    <?php } ?>
  </table>
  <?php } else { ?>
    <p style="text-align:center;">Belum ada data</p>
  <?php } ?>
</div>

</body>
</html>
