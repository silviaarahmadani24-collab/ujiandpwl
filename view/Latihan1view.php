<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>

    <h2>Daftar Mahasiswa</h2>

    <?php
    $i = 1;

    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>";
    echo "<th>NO.</th>";
    echo "<th>NIM</th>";
    echo "<th>NAMA MAHASISWA</th>";
    echo "<th>ALAMAT</th>";
    echo "<th>NO.TELP</th>";
    echo "</tr>";

    foreach ($datamhs as $mhs) {
        echo "<tr>";
        echo "<td>" . $i++ . "</td>";
        echo "<td>" . $mhs['nim'] . "</td>";
        echo "<td>" . $mhs['nama'] . "</td>";
        echo "<td>" . $mhs['alamat'] . "</td>";
        echo "<td>" . $mhs['telp'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
    ?>

    <p>Admin, <?= htmlspecialchars($nama_user) ?></p>

</body>
</html>