<?php

include 'koneksi.php';
include 'saw.php';

$nama = $_POST['nama'];

$c1 = $_POST['c1'];
$c2 = $_POST['c2'];
$c3 = $_POST['c3'];
$c4 = $_POST['c4'];
$c5 = $_POST['c5'];

$query = "INSERT INTO kuesioner_mandiri
(nama, c1, c2, c3, c4, c5)

VALUES

('$nama','$c1','$c2','$c3','$c4','$c5')";

mysqli_query($conn, $query);


// PROSES SAW
$hasilSAW = hitungSAW($c1, $c2, $c3, $c4, $c5);


// JALANKAN PYTHON KNN
$command = "python python/knn.py $c1 $c2 $c3 $c4 $c5";

$output = shell_exec($command);

$hasilKNN = json_decode($output, true);

?>