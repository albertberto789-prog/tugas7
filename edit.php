<?php 
include 'koneksi.php'; 
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas='$id'");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kelas</title>
</head>
<body>
    <h2>Edit Kelas</h2>
    <form method="POST">
        Nama Kelas: <input type="text" name="nama_kelas" value="<?php echo $row['nama_kelas']; ?>" required><br><br>
        Tingkat: <input type="number" name="tingkat" value="<?php echo $row['tingkat']; ?>" required><br><br>
        <input type="submit" name="update" value="Update">
    </form>

    <?php
    if (isset($_POST['update'])) {
        $nama = $_POST['nama_kelas'];
        $tingkat = $_POST['tingkat'];

        mysqli_query($koneksi, "UPDATE kelas SET nama_kelas='$nama', tingkat='$tingkat' WHERE id_kelas='$id'");
        header("Location: index.php");
    }
    ?>
</body>
</html>
