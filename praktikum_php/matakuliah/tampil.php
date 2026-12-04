<?php
include "../koneksi.php";
$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($koneksi, $query);
$query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$result_sks = mysqli_query($koneksi, $query_sks);
$data_sks = mysqli_fetch_assoc($result_sks);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>

    <style>
        table {
            border-collapse: collapse;
            width: 90%;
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

    <h2>DAFTAR DATA MATA KULIAH</h2>

    <a href="../index.php">Kembali ke Menu Utama</a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>

        <?php
        $no = 1;

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['kode_mk']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_mk']); ?></td>
            <td><?php echo htmlspecialchars($row['sks']); ?></td>
            <td><?php echo htmlspecialchars($row['semester']); ?></td>
            <td><?php echo htmlspecialchars($row['jenis']); ?></td>
            <td><?php echo htmlspecialchars($row['dosen_pengampu']); ?></td>
        </tr>
        <?php
        }
        ?>

    </table>

    <p>
        Total Seluruh SKS:
        <?php echo $data_sks['total_sks'] ?? 0; ?> SKS
    </p>

</body>
</html>
