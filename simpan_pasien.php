<?php

include "koneksi.php";

/* =========================
AMBIL DATA FORM
========================= */

$nama = $_POST['nama'];
$no_rm = $_POST['no_rm'];
$alamat = $_POST['alamat'];
$usia = $_POST['usia'];
$nik = $_POST['nik'];
$email = $_POST['email'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$bpjs = $_POST['bpjs'];
$telepon = $_POST['telepon'];

$sistolik = $_POST['sistolik'];
$diastolik = $_POST['diastolik'];
$respirasi = $_POST['respirasi'];
$suhu = $_POST['suhu'];
$nadi = $_POST['nadi'];
$gds = $_POST['gds'];
$spo2 = $_POST['spo2'];
$bb = $_POST['bb'];
$tb = $_POST['tb'];

$anamnesa = $_POST['anamnesa'];
/* =========================
AUTO DETEKSI GEJALA AI
========================= */

$anamnesa_lower = strtolower($anamnesa);

/* default semua gejala = 0 */

$fitur = [

'cemas'=>0,
'syok'=>0,
'sakit_kepala'=>0,
'pusing'=>0,
'mudah_lelah'=>0,
'sesak_nafas'=>0,
'bab_cair'=>0,
'bab_lendir_darah'=>0,
'diare'=>0,
'batuk'=>0,
'pilek'=>0,
'kejang'=>0,
'demam'=>0,
'bengkak_bahu'=>0,
'nyeri_tenggorokan'=>0,
'nyeri_ulu_hati'=>0,
'nyeri_perut'=>0,
'nyeri_dada'=>0,
'nyeri_pinggang'=>0,
'mual'=>0,
'muntah'=>0,
'lemas'=>0,
'tidak_nafsu_makan'=>0,
'mimisan'=>0,
'kaki_tangan_kaku'=>0,
'badan_ngilu'=>0,
'mata_perih'=>0,
'penurunan_kesadaran'=>0,
'kesemutan'=>0,
'stroke'=>0,
'ada_luka'=>0,
'tidak_bisa_berdiri'=>0,
'gusi_bengkak'=>0,
'badan_kuning'=>0,
'sering_haus'=>0,
'keringet_dingin'=>0,
'insomnia'=>0

];

/* cek otomatis dari anamnesa */

foreach($fitur as $key => $value){

    if(
    strpos($anamnesa_lower, $key) !== false
    ){

        $fitur[$key] = 1;

    }

}

$aksi = $_POST['aksi'];

/* =========================
SIMPAN DATABASE
========================= */

mysqli_query($conn, "

INSERT INTO pasien
(
nama,
no_rm,
alamat,
usia,
nik,
email,
jenis_kelamin,
bpjs,
telepon,

sistolik,
diastolik,
respirasi,
suhu,
nadi,
gds,
spo2,
bb,
tb,

anamnesa
)

VALUES
(
'$nama',
'$no_rm',
'$alamat',
'$usia',
'$nik',
'$email',
'$jenis_kelamin',
'$bpjs',
'$telepon',

'$sistolik',
'$diastolik',
'$respirasi',
'$suhu',
'$nadi',
'$gds',
'$spo2',
'$bb',
'$tb',

'$anamnesa'
)

");

/* =========================
AMBIL ID TERAKHIR
========================= */

$id = mysqli_insert_id($conn);

/* =========================
SAVE / SUBMIT
========================= */

if($aksi == "save"){

    header("Location: pasien.php");

}else{

    header("Location: rekam-medis.php?id=$id");

}

?>