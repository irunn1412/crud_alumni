<?php include 'koneksi.php' ; ?>
<!DOCTYPE html>
<html>
<head>
    <body>
        <h1>Data Siswa</h1>
        <a href="tambah.php">Tambah Siswa</a>
        <br><br>
        <table border="1" cellpadding="10">
            <tr>
               
                <th>Nama</th>
                <th>Kelas</th>
                <th>Tahun Lulus</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = mysqli_query($koneksi, "SELECT * FROM siswa");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
            
            <td>" . $row['nama'] . "</td>
            <td>" . $row['kelas'] . "</td>
            <td>" . $row['umur'] . "</td>
            <td>
            <a href='edit.php?id= " . $row['id'] . "'>Edit</a> |
            <a href='hapus.php?id=" . $row['id'] . "' onclick='return confirm(\"Hapus data ini?\
            </td>
            </tr>";
            }
            ?>
        </table>           
    </body>

 </html>