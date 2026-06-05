<?php

include 'koneksi.php';
include 'saw.php';

$nama = $_POST['nama'];
$pilihan = $_POST['pilihan'];

$c1 = $_POST['c1'];
$c2 = $_POST['c2'];
$c3 = $_POST['c3'];
$c4 = $_POST['c4'];
$c5 = $_POST['c5'];

$query = "INSERT INTO kuesioner_mandiri
(nama, pilihan_awal, c1, c2, c3, c4, c5)

VALUES

('$nama', '$pilihan', '$c1', '$c2', '$c3', '$c4', '$c5')";

mysqli_query($conn, $query);

$hasil = hitungSAW($c1, $c2, $c3, $c4, $c5);

?>

<!DOCTYPE html>

<html>

<head>

```
<title>Hasil SPK</title>
```

</head>

<body>

```
<h1>Hasil Rekomendasi Karir</h1>

<h2>
    Nama:
    <?= $nama; ?>
</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>Ranking</th>
        <th>Karir</th>
        <th>Skor</th>
    </tr>

    <?php foreach($hasil as $index => $item): ?>

    <tr>

        <td>
            <?= $index + 1; ?>
        </td>

        <td>
            <?= $item['nama']; ?>
        </td>

        <td>
            <?= number_format($item['nilai'], 3); ?>
        </td>

    </tr>

    <?php endforeach; ?>

</table>
```

</body>

</html>