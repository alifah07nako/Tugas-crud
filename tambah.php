<?php
require_once 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_siswa'];
    $kelas  = $_POST['kelas'];
    $status = $_POST['status'];
    $tgl    = $_POST['tanggal'];

    $query = "INSERT INTO tb_absensi (nama_siswa, kelas, status, tanggal)
              VALUES ('$nama', '$kelas', '$status', '$tgl')";

    $result = $conn->query($query);

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        die("Gagal insert data: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            width: 450px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        /* BUTTON VERTICAL */
        button {
            width: 100%;
            padding: 10px;
            background-color: #6fa8b6;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 10px;
        }

        button:hover {
            background-color: #5c97a5;
        }

        .btn-batal {
            display: block;
            width: 100%;
            text-align: center;
            padding: 10px;
            background-color: #ccc;
            color: black;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
        }

        .btn-batal:hover {
            background-color: #b5b5b5;
        }
    </style>
</head>

<body>

<h2>Tambah Data</h2>

<form method="POST">

    <label>Nama Siswa</label>
    <input type="text" name="nama_siswa" required>

    <label>Kelas</label>
    <input type="text" name="kelas" required>

    <label>Status</label>
    <select name="status" required>
        <option value="Hadir">Hadir</option>
        <option value="Izin">Izin</option>
        <option value="Sakit">Sakit</option>
        <option value="Alpa">Alpa</option>
    </select>

    <label>Tanggal</label>
    <input type="date" name="tanggal" required>

    <!-- tombol vertikal -->
    <button type="submit" name="simpan">Simpan</button>
    <a href="index.php" class="btn-batal">Batal</a>

</form>

</body>
</html>