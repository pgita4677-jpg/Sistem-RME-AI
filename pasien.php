<?php

include "koneksi.php";

/* =========================
GENERATE NOMOR RM
========================= */

$tahun = date("Y");

/* ambil id terakhir */

$queryRM = mysqli_query(

$conn,

"SELECT id FROM pasien
ORDER BY id DESC
LIMIT 1"

);

$dataRM = mysqli_fetch_assoc($queryRM);

/* jika belum ada data */

if($dataRM == null){

    $nomor = 1;

}else{

    $nomor = $dataRM['id'] + 1;

}

/* format angka */

$urut = str_pad(
    $nomor,
    4,
    "0",
    STR_PAD_LEFT
);

/* hasil akhir */

$no_rm = "RM".$tahun.$urut;

?>


<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Registrasi Pasien</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#efefef;
}

/* HEADER */

.header{

    background:#90A7D8;

    height:60px;

    display:flex;
    align-items:center;
    justify-content:space-between;

    padding:0 20px;

    color:#000;

}

.header-left{

    display:flex;
    align-items:center;

    gap:10px;

    font-size:18px;
    font-weight:bold;

    cursor:pointer;

}

.header-right{

    font-size:18px;

}

/* CONTAINER */

.container{

    padding:25px;

}

.section-title{

    font-size:20px;

    margin-bottom:15px;

}

/* FORM GRID */

.form-grid{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:20px;

}

.form-group{

    display:flex;
    flex-direction:column;

}

.form-group label{

    margin-bottom:6px;

    font-size:14px;

}

.form-group input{

    padding:10px;

    border:1px solid #bbb;

    border-radius:6px;

    outline:none;

}

/* SEARCH */

.search-box{

    display:flex;
    justify-content:flex-end;

    margin-bottom:20px;

}

.search-box input{

    width:280px;

    padding:10px;

    border:1px solid #ccc;

    border-radius:20px;

}

/* PEMERIKSAAN */

.pemeriksaan{

    margin-top:30px;

}

.pemeriksaan-grid{

    display:grid;

    grid-template-columns:repeat(3,1fr);

    gap:20px;

}

.row{

    display:flex;
    align-items:center;

    gap:10px;

    margin-bottom:12px;

}

.row label{

    width:120px;

    font-size:14px;

}

.row input{

    flex:1;

    padding:10px;

    border:1px solid #bbb;

    border-radius:6px;

}

/* ANAMNESA */

.anamnesa{

    margin-top:25px;

}

textarea{

    width:100%;

    height:120px;

    padding:12px;

    border:1px solid #bbb;

    border-radius:8px;

    resize:none;

}

/* BUTTON */

.button-area{

    display:flex;

    justify-content:flex-end;

    margin-top:20px;

    gap:15px;

}

button{

    background:#4F7EF7;

    color:white;

    border:none;

    padding:12px 28px;

    border-radius:8px;

    cursor:pointer;

    transition:0.3s;

}

button:hover{

    background:#3768e0;

}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">

    <div
    class="header-left"

    onclick="window.location='dashboard.php'">

        ← Dashboard

    </div>

    <div class="header-right">

        Poltekes Care

    </div>

</div>

<!-- FORM -->

<form action="simpan_pasien.php" method="POST">

<!-- CONTAINER -->

<div class="container">

    <!-- SEARCH -->

    <div class="search-box">

        <input
        type="text"

        placeholder="Masukan No.RM/NIK/BPJS">

    </div>

    <!-- IDENTITAS -->

    <div class="section-title">

        Identitas

    </div>

    <div class="form-grid">

        <div class="form-group">

            <label>Nama*</label>

            <input
            type="text"

            name="nama"

            placeholder="Nama Lengkap"

            required>

        </div>

        <div class="form-group">

            <label>No RM</label>

            <input
            type="text"

            name="no_rm"

            value="<?php echo $no_rm; ?>"
            readonly>

        </div>

        <div class="form-group">

            <label>Alamat*</label>

            <input
            type="text"

            name="alamat"

            placeholder="Nama Kota"

            required>

        </div>

        <div class="form-group">

            <label>Usia*</label>

            <input
            type="number"

            name="usia"

            placeholder="Usia Pasien"

            required>

        </div>

        <div class="form-group">

            <label>NIK*</label>

            <input
            type="text"

            name="nik"

            placeholder="xxxxxxxxxxxxxxxx"

            required>

        </div>

        <div class="form-group">

            <label>Email*</label>

            <input
            type="email"

            name="email"

            placeholder="pgjxxxx@gmail.com"

            required>

        </div>

        <div class="form-group">

            <label>Jenis Kelamin*</label>

            <input
            type="text"

            name="jenis_kelamin"

            placeholder="L/P"

            required>

        </div>

        <div class="form-group">

            <label>BPJS*</label>

            <input
            type="text"

            name="bpjs"

            placeholder="xxxxxxxxxxxxxxxx"

            required>

        </div>

        <div class="form-group">

            <label>No Telepon*</label>

            <input
            type="text"

            name="telepon"

            placeholder="xxxxxxxxxx"

            required>

        </div>

    </div>

    <!-- PEMERIKSAAN -->

    <div class="pemeriksaan">

        <div class="section-title">

            Pemeriksaan

        </div>

        <div class="pemeriksaan-grid">

            <!-- KOLOM 1 -->

            <div>

                <div class="row">

                    <label>Tekanan Darah</label>

                    <div style="display:flex; gap:10px; width:100%;">

                        <input
                        type="number"

                        name="sistolik"

                        placeholder="Sistolik"

                        required>

                        <input
                        type="number"

                        name="diastolik"

                        placeholder="Diastolik"

                        required>

                    </div>

                </div>

                <div class="row">

                    <label>Respirasi</label>

                    <input
                    type="number"

                    name="respirasi"

                    placeholder="x/menit"

                    required>

                </div>

                <div class="row">

                    <label>Suhu</label>

                    <input
                    type="number"

                    step="0.1"

                    name="suhu"

                    placeholder="C"

                    required>

                </div>

            </div>

            <!-- KOLOM 2 -->

            <div>

                <div class="row">

                    <label>Nadi</label>

                    <input
                    type="number"

                    name="nadi"

                    placeholder="x/menit"

                    required>

                </div>

                <div class="row">

                    <label>GDS</label>

                    <input
                    type="number"

                    name="gds"

                    placeholder="Mg/dL"

                    required>

                </div>

                <div class="row">

                    <label>SPO2</label>

                    <input
                    type="number"

                    name="spo2"

                    placeholder="%"

                    required>

                </div>

            </div>

            <!-- KOLOM 3 -->

            <div>

                <div class="row">

                    <label>Berat Badan</label>

                    <input
                    type="number"

                    name="bb"

                    placeholder="kg"

                    required>

                </div>

                <div class="row">

                    <label>Tinggi Badan</label>

                    <input
                    type="number"

                    name="tb"

                    placeholder="cm"

                    required>

                </div>

            </div>

        </div>

    </div>

    <!-- ANAMNESA -->

    <div class="anamnesa">

        <div class="section-title">

            Anamnesa

        </div>

        <textarea

        name="anamnesa"

        placeholder="Isi anamnesa pasien"

        required>

        </textarea>

    </div>

    <!-- BUTTON -->
    <div class="button-area">

    <button
    type="submit"

    name="aksi"

    value="save">

        Save

    </button>

    <button
    type="submit"

    name="aksi"

    value="submit">

        Submit

    </button>

    </div>
    

</div>

</form>

</body>
</html>