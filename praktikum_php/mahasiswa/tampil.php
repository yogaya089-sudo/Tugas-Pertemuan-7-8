<?php
include "../koneksi.php";
$query = "SELECT * FROM mahasiswa ORDER BY nim ASC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: lightgray;
        }
    </style>
</head>
<body>
    <h2>DAFTAR DATA MAHASISWA</h2>

    <a href="../index.php">Kembali ke Menu Utama</a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nim']); ?></td>
            <td><?php echo htmlspecialchars($row['nama']); ?></td>
            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
            <td><?php echo htmlspecialchars($row['angkatan']); ?></td>
        </tr>
        <?php
        }
        ?>

    </table>

    <p>
        Total Mahasiswa:
        <?php echo mysqli_num_rows($result); ?>
        orang
    </p>

</body>
</html>