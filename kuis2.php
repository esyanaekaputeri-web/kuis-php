<?php
function hitungNilaiAkhir($tugas, $uts, $uas) {
    return round(0.3 * $tugas + 0.3 * $uts + 0.4 * $uas);
}
$nilai = hitungNilaiAkhir(80, 80, 88);
$status = $nilai >= 70 ? "Lulus" : "Tidak Lulus";
echo "Output :<br>Nilai Akhir: $nilai<br>Status: $status";