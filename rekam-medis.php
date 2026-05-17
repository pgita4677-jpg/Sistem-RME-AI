<?php
include "koneksi.php";

/* =========================
AMBIL ID PASIEN
========================= */
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    die("ID pasien tidak ditemukan!");
}

/* =========================
AMBIL DATA PASIEN
========================= */
$query = mysqli_query($conn, "SELECT * FROM pasien WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pasien tidak ditemukan!");
}

/* =========================
DATA PASIEN
========================= */
$nama = $data['nama'];
$usia = $data['usia'];
$jk = $data['jenis_kelamin'];
$no_rm = $data['no_rm'];
$nik = $data['nik'];
$bpjs = $data['bpjs'];
$alamat = $data['alamat'];
$email = $data['email'];
$telepon = $data['telepon'];
$anamnesa = strtolower($data['anamnesa']);

/* =========================
TANDA VITAL
========================= */
$sistolik = $data['sistolik'];
$diastolik = $data['diastolik'];
$spo2 = $data['spo2'];
$nadi = $data['nadi'];
$suhu = $data['suhu'];
$respirasi = $data['respirasi'];
$gds = $data['gds'];
$bb = $data['bb'];
$tb = $data['tb'];

/* =========================
FEATURE GEJALA (0/1)
========================= */
$fitur_list = [
'cemas','syok','sakit_kepala','pusing','mudah_lelah','sesak_nafas',
'bab_cair','bab_lendir_darah','diare','batuk','pilek','kejang','demam',
'bengkak_bahu','nyeri_tenggorokan','nyeri_ulu_hati','nyeri_perut',
'nyeri_dada','nyeri_pinggang','mual','muntah','lemas','tidak_nafsu_makan',
'mimisan','kaki_tangan_kaku','badan_ngilu','mata_perih','penurunan_kesadaran',
'kesemutan','stroke','ada_luka','tidak_bisa_berdiri','gusi_bengkak',
'badan_kuning','sering_haus','keringet_dingin','insomnia'
];

$fitur = [];
foreach ($fitur_list as $f) {
    $fitur[$f] = (strpos($anamnesa, $f) !== false) ? 1 : 0;
}

/* =========================
JALANKAN PYTHON AI
========================= */
$python = "python"; // kalau error, ganti full path python.exe

$command = $python . " ai/prediksi.py "
. escapeshellarg($usia) . " "
. escapeshellarg($sistolik) . " "
. escapeshellarg($diastolik) . " "
. escapeshellarg($nadi) . " "
. escapeshellarg($respirasi) . " "
. escapeshellarg($suhu) . " "
. escapeshellarg($spo2) . " "
. escapeshellarg($gds) . " "
. escapeshellarg($bb) . " "
. escapeshellarg($tb);


foreach ($fitur as $val) {
    $command .= " " . escapeshellarg($val);
}

/* =========================
JALANKAN PYTHON
========================= */

$output = shell_exec($command . " 2>&1");

$hasil_ai = trim($output);

/* =========================
JIKA AI GAGAL
========================= */

if ($hasil_ai == "") {
    $hasil_ai = "AI ERROR / PYTHON TIDAK TERBACA";
}

/* =========================
SIMPAN HASIL AI KE DATABASE
========================= */

mysqli_query($conn,
"UPDATE pasien 
SET hasil_ai='$hasil_ai'
WHERE id='$id'");
?>
<!DOCTYPE html>

<html>
<head>
<title>Rekam Medis AI</title>
<style>
body{font-family:Arial;background:#f2f2f2;margin:0}
.header{background:#4B6BFB;color:white;padding:15px;display:flex;justify-content:space-between}
.container{padding:20px}
.card{background:white;padding:15px;margin-bottom:15px;border-radius:10px}
.grid{display:flex;gap:15px;flex-wrap:wrap}
.col{flex:1;min-width:300px}
.ai-box{background:white;padding:20px;border-left:6px solid #4B6BFB;border-radius:10px}
.hasil{font-size:28px;font-weight:bold;color:#4B6BFB;text-align:center;margin-top:10px}
.btn{padding:10px 20px;border:none;border-radius:8px;cursor:pointer}
.btn-blue{background:#4B6BFB;color:white}
.btn-grey{background:#999;color:white}
</style>
</head>

<body>

<div class="header">
<div>← Rekam Medis AI</div>
<div><?= $nama; ?></div>
</div>

<div class="container">

<div class="grid">
<div class="card col">
<h3>Data Pasien</h3>
<p>Nama: <?= $nama; ?></p>
<p>Usia: <?= $usia; ?></p>
<p>JK: <?= $jk; ?></p>
<p>No RM: <?= $no_rm; ?></p>
<p>Alamat: <?= $alamat; ?></p>
</div>

<div class="card col">
<h3>Tanda Vital</h3>
<p>TD: <?= $sistolik; ?>/<?= $diastolik; ?></p>
<p>SPO2: <?= $spo2; ?></p>
<p>Nadi: <?= $nadi; ?></p>
<p>Suhu: <?= $suhu; ?></p>
<p>GDS: <?= $gds; ?></p>
</div>
</div>

<div class="ai-box">
<h3>🧠 Hasil Prediksi AI</h3>
<div class="hasil"><?= $hasil_ai; ?></div>
</div>

<br>

<button class="btn btn-blue" onclick="window.location='dashboard.php'">Dashboard</button>
<button class="btn btn-grey" onclick="window.print()">Cetak</button>

</div>

</body>
</html>