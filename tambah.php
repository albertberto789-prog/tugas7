<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kelas</title>
</head>
<body>
    <h2>Tambah Kelas</h2>
    <form method="POST">
        Nama Kelas: <input type="text" name="nama_kelas" required><br><br>
        Tingkat: <input type="number" name="tingkat" required><br><br>
        <input type="submit" name="simpan" value="Simpan">
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama_kelas'];
        $tingkat = $_POST['tingkat'];

        $query = "INSERT INTO kelas (nama_kelas, tingkat) VALUES ('$nama', '$tingkat')";
        mysqli_query($koneksi, $query);

        header("Location: index.php");
    }
    ?>
</body>
</html>
