<!DOCTYPE html>

<html>

<head>

```
<title>SPK Jalur Karir PTI</title>

<link rel="stylesheet" href="style.css">
```

</head>

<body>

```
<h1>SPK Rekomendasi Jalur Karir Mahasiswa PTI</h1>

<form action="proses.php" method="POST">

    <input type="text" name="nama" placeholder="Nama Mahasiswa" required>

    <select name="pilihan">
        <option>Software Developer</option>
        <option>Data Analyst</option>
        <option>Network Engineer</option>
        <option>UI/UX Designer</option>
        <option>Cyber Security</option>
    </select>

    <h3>C1 - Pemrograman</h3>
    <input type="number" name="c1" min="1" max="5" required>

    <h3>C2 - Data Science</h3>
    <input type="number" name="c2" min="1" max="5" required>

    <h3>C3 - Networking</h3>
    <input type="number" name="c3" min="1" max="5" required>

    <h3>C4 - UI/UX</h3>
    <input type="number" name="c4" min="1" max="5" required>

    <h3>C5 - Cyber Security</h3>
    <input type="number" name="c5" min="1" max="5" required>

    <button type="submit">
        Proses SPK
    </button>

</form>
```

</body>

</html>