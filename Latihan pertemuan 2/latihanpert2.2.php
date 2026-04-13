<?php
$brg1 = "Buku";
$brg2 = "Mouse";
$brg3 = "FlashDisk";
$brg4 = "Pulpen";

$harga1 = 17500;
$harga2 = 30000; 
$harga3 = 70000;
$harga4 = 22300;

$jmlbrg1 = 2;
$jmlbrg2 = 5;
$jmlbrg3 = 1;
$jmlbrg4 = 3;

$th1 = $jmlbrg1 * $harga1;
$th2 = $jmlbrg2 * $harga2;
$th3 = $jmlbrg3 * $harga3;
$th4 = $jmlbrg4 * $harga4;
$tharga = $th1 + $th2 + $th3 + $th4;

$diskon = 5;
$tdiskon = ($diskon * $tharga) / 100;
$tdibayar = $tharga - $tdiskon;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Peralatan Yang Dibeli</title>
    <style>
        body {
            font-size: 14pt;
            text-align: center;
            font-family: Arial;
        }

        .judul {
            color: blue;
            font-size: 22px;
            margin-bottom: 20px;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            font-size: 14pt;
        }

        td {
            border: 1px solid black;
            padding: 8px;
        }

        .kanan {
            text-align: right;
        }

        .tengah {
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="judul">
    Contoh Perhitungan dengan PHP
</div>

<table>

<tr>
    <td colspan="4" class="tengah">
        Daftar Pemesanan Peralatan Kantor
    </td>
</tr>

<tr class="tengah">
    <td>Nama Peralatan</td>
    <td>Jumlah</td>
    <td>Harga Satuan</td>
    <td>Jumlah Harga</td>
</tr>

<tr>
    <td><?php echo $brg1; ?></td>
    <td class="kanan"><?php echo $jmlbrg1; ?></td>
    <td class="kanan"><?php echo $harga1; ?></td>
    <td class="kanan"><?php echo $th1; ?></td>
</tr>

<tr>
    <td><?php echo $brg2; ?></td>
    <td class="kanan"><?php echo $jmlbrg2; ?></td>
    <td class="kanan"><?php echo $harga2; ?></td>
    <td class="kanan"><?php echo $th2; ?></td>
</tr>

<tr>
    <td><?php echo $brg3; ?></td>
    <td class="kanan"><?php echo $jmlbrg3; ?></td>
    <td class="kanan"><?php echo $harga3; ?></td>
    <td class="kanan"><?php echo $th3; ?></td>
</tr>

<tr>
    <td><?php echo $brg4; ?></td>
    <td class="kanan"><?php echo $jmlbrg4; ?></td>
    <td class="kanan"><?php echo $harga4; ?></td>
    <td class="kanan"><?php echo $th4; ?></td>
</tr>

<tr>
    <td colspan="3" class="kanan">Total Harga</td>
    <td class="kanan"><?php echo $tharga; ?></td>
</tr>

<tr>
    <td colspan="3" class="kanan">
        Diskon (<?php echo $diskon; ?>%)
    </td>
    <td class="kanan"><?php echo $tdiskon; ?></td>
</tr>

<tr>
    <td colspan="3" class="kanan">Jumlah harus dibayar</td>
    <td class="kanan"><?php echo $tdibayar; ?></td>
</tr>

</table>

</body>
</html>