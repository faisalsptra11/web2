<!DOCTYPE html>
<html>
<head>
    <title>Contoh Counter</title>
</head>
<body>

<?php
$nama_file = "counter.dat";

// cek apakah file ada
if (file_exists($nama_file)) {
    $berkas = fopen($nama_file, "r");
    $pencacah = (int) fgets($berkas);
    fclose($berkas);

    $pencacah++;
} else {
    $pencacah = 1;
}

// simpan pencacah ke file
$berkas = fopen($nama_file, "w");
fwrite($berkas, $pencacah);
fclose($berkas);

// tampilkan ke halaman
echo "Anda pengunjung ke- $pencacah <br>";
?>

</body>
</html>