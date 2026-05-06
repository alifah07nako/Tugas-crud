<?php
require_once 'config/koneksi.php';

// Query ambil data
$query = "SELECT * FROM tb_absensi ORDER BY id DESC";
$result = $conn->query($query);

// Cek error query
if (!$result) {
  die("Query gagal: " . $conn->error);
}

?>

<!DOCTYPE html>
<html>

<head>
  <title>Data Absensi</title>
  <style>
    table {
      border-collapse: collapse;
      width: 100%;
    }

    table,
    th,
    td {
      border: 1px solid black;
      padding: 8px;
    }

    th {
      background-color: #eee;
    }
  </style>
</head>

<body>

  <div class="container">
  <h2>Data Absensi Siswa</h2>
  <a href="tambah.php">+ Tambah Data</a>
  <table>
    <tr>
      <th>No</th>
      <th>Nama Siswa</th>
      <th>Status</th>
      <th>Tanggal</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    // Loop data
    while ($row = $result->fetch_assoc()) {
    ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
        <td><?= htmlspecialchars($row['status']); ?></td>
        <td><?= htmlspecialchars($row['tanggal']); ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
          <a href="hapus.php?id=<?= $row['id']; ?>"
            onclick="return confirm('Yakin ingin menghapus data ini?')">
            Hapus
          </a>
        </td>
      </tr>
    <?php
    }
    ?>

<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 30px;
}
.container {
    max-width: 800px;
    margin: auto;
}

h2 {
    margin-bottom: 5px;
}

.btn {
    display: inline-block;
    margin-bottom: 15px;
    text-decoration: none;
    color: blue;
}

    table {
        border-collapse: separate;
        border-spacing: 0;
        width: 60%;
        background-color: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background-color: #6fa8b6;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #e9ecef;
    }
            
    th, td {
        border: none;
    }
</style>
  </table>

</body>

</html>