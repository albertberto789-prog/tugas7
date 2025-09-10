<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas</title>
</head>
<body>
    <h2>Data Kelas</h2>
    <a href="tambah.php">Tambah Kelas</a>
    <br><br>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nama Kelas</th>
            <th>Tingkat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM kelas");
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>{$row['id_kelas']}</td>
                    <td>{$row['nama_kelas']}</td>
                    <td>{$row['tingkat']}</td>
                    <td>
                        <a href='edit.php?id={$row['id_kelas']}'>Edit</a> | 
                        <a href='hapus.php?id={$row['id_kelas']}' onclick=\"return confirm('Yakin hapus?');\">Hapus</a>
                    </td>
                </tr>";
        }
        ?>
    </table>
</body>
</html>
