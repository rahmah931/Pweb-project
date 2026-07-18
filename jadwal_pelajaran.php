<?php
// Array multidimensi
$jadwal = [
    [
        "hari" => "Senin",
        "matkul" => "Matematika",
        "guru" => "Bapak Budi",
        "jam" => "08.00 - 10.00"
    ],
    [
        "hari" => "Selasa",
        "matkul" => "Bahasa Indonesia",
        "guru" => "Ibu Sinta",
        "jam" => "10.00 - 12.00"
    ],
    [
        "hari" => "Rabu",
        "matkul" => "Kimia",
        "guru" => "Bapak Andi",
        "jam" => "13.00 - 15.00"
    ],
    [
        "hari" => "Kamis",
        "matkul" => "Fisika",
        "guru" => "Ibu Rina",
        "jam" => "09.00 - 11.00"
    ],
    [
        "hari" => "Jumat",
        "matkul" => "Pancasila",
        "guru" => "Bapak Dedi",
        "jam" => "08.00 - 10.00"
    ]
];

// Function menghitung jumlah jadwal
function jumlahJadwal($jadwal){
    return count($jadwal);
}

// Function mencari jadwal berdasarkan hari
function cariJadwal($jadwal, $hari){
    foreach($jadwal as $data){
        if($data["hari"] == $hari){
            return $data;
        }
    }
    return null;
}

$hasil = null;

if(isset($_POST['cari']) && !empty($_POST['hari'])){
    $hari = $_POST['hari'];
    $hasil = cariJadwal($jadwal, $hari);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Jadwal Kuliah</title>
</head>
<body>

<center>

<h2>APLIKASI JADWAL KULIAH</h2>
<p>Silakan pilih hari untuk melihat jadwal kuliah.</p>

<table border="1" cellpadding="8" cellspacing="0">
<tr bgcolor="lightblue">
    <th>No</th>
    <th>Hari</th>
    <th>Mata Kuliah</th>
    <th>Guru</th>
    <th>Jam</th>
</tr>

<?php
$no = 1;
foreach($jadwal as $data){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $data['hari'] ?></td>
    <td><?= $data['matkul'] ?></td>
    <td><?= $data['guru'] ?></td>
    <td><?= $data['jam'] ?></td>
</tr>
<?php } ?>

</table>

<br>

<b>Jumlah Jadwal :</b> <?= jumlahJadwal($jadwal); ?>

<hr width="500">

<h3>Cari Jadwal Kuliah</h3>

<form method="post">
<select name="hari" required>
    <option value="">-- Pilih Hari --</option>
    <option value="Senin">Senin</option>
    <option value="Selasa">Selasa</option>
    <option value="Rabu">Rabu</option>
    <option value="Kamis">Kamis</option>
    <option value="Jumat">Jumat</option>
</select>

    <input type="submit" name="cari" value="Cari">
</form>

<?php
if($hasil != null){
    
?>

<br>

<table border="1" cellpadding="8">
<tr>
    <th>Hari</th>
    <td><?= $hasil['hari']; ?></td>
</tr>
<tr>
    <th>Mata Kuliah</th>
    <td><?= $hasil['matkul']; ?></td>
</tr>
<tr>
    <th>Guru</th>
    <td><?= $hasil['guru']; ?></td>
</tr>
<tr>
    <th>Jam</th>
    <td><?= $hasil['jam']; ?></td>
</tr>
</table>

<?php } ?>

</center>

</body>
</html>