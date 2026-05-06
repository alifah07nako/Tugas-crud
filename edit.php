<?php
require_once 'config/koneksi.php';

$id = $_GET['id'];

// Ambil data lama
$data = $conn->query("SELECT * FROM tb_absensi WHERE id='$id'")
             ->fetch_assoc();

if (isset($_POST['update'])) {
    $nama   = $_POST['nama_siswa'];
    $kelas  = $_POST['kelas'];
    $status = $_POST['status'];
    $tgl    = $_POST['tanggal'];

    $query = "UPDATE tb_absensi SET
                nama_siswa='$nama',
                kelas='$kelas',
                status='$status',
                tanggal='$tgl'
              WHERE id='$id'";

    if ($conn->query($query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal update: " . $conn->error;
    }
}
?>

<h2>Edit Data</h2>

<form method="POST">
    Nama Siswa:<br>
    <input type="text" name="nama_siswa" value="<?= $data['nama_siswa']; ?>"><br><br>

    Kelas:<br>
    <input type="text" name="kelas" value="<?= $data['kelas']; ?>"><br><br>

    Status:<br>
    <select name="status">
        <option value="Hadir" <?= $data['status']=='Hadir'?'selected':''; ?>>Hadir</option>
        <option value="Izin" <?= $data['status']=='Izin'?'selected':''; ?>>Izin</option>
        <option value="Sakit" <?= $data['status']=='Sakit'?'selected':''; ?>>Sakit</option>
        <option value="Alpa" <?= $data['status']=='Alpa'?'selected':''; ?>>Alpa</option>
    </select><br><br>

    Tanggal:<br>
    <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>