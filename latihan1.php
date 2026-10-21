<?php
$nim = "250030014";
$nama = "Ni Putu Esyana Eka Puteri";
$kodeJurusan = "SI";
$angkatan = 2025;
$umur = 19;
$gender = "perempuan";
$hobi = ["Dance"];

echo "Biodata Mahasiswa<br>";
echo "NIM: $nim<br>";
echo "Nama: $nama<br>";
echo "Kode Jurusan: $kodeJurusan<br>";
echo "Angkatan: $angkatan<br>";
echo "Umur: $umur tahun<br>";
echo "Gender: $gender<br>";
echo "Hobi: " . implode(", ", $hobi);
?>