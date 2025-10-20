<?php
include("koneksi.php");

$query = 'SELECT * FROM public."TB_prestasi" ORDER BY id_prestasi ASC';
$result = pg_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Prestasi</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f4a6c2;
        }
        h2 {
            text-align: center;
            color: #d63384;
        }
    </style>
</head>
<body>
    <h2>Daftar Prestasi</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Prestasi</th>
            <th>Tahun</th>
            <th>Keterangan</th>
        </tr>
        <?php
        if ($result) {
            while ($row = pg_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id_prestasi']}</td>
                        <td>{$row['nama_prestasi']}</td>
                        <td>{$row['tahun']}</td>
                        <td>{$row['keterangan']}</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Gagal mengambil data: " . pg_last_error($conn) . "</td></tr>";
        }
        ?>
    </table>
</body>
</html>
