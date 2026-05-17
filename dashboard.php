<?php

session_start();
include "koneksi.php";

/* =========================
CEK LOGIN
========================= */

if(!isset($_SESSION['user'])){

header("Location: login.php");
exit;

}

$user = $_SESSION['user'];

/* =========================
TOTAL PASIEN
========================= */

$q_pasien = mysqli_query($conn,
"SELECT COUNT(*) as total FROM pasien");

$d_pasien = mysqli_fetch_assoc($q_pasien);

$total_pasien = $d_pasien['total'];

/* =========================
TOTAL PREDIKSI AI
========================= */

$q_ai = mysqli_query($conn,
"SELECT COUNT(*) as total 
FROM pasien
WHERE hasil_ai IS NOT NULL
AND hasil_ai != ''");

$d_ai = mysqli_fetch_assoc($q_ai);

$total_ai = $d_ai['total'];

/* =========================
PENYAKIT TERBANYAK
========================= */

$q_penyakit = mysqli_query($conn,
"SELECT hasil_ai, COUNT(*) as jumlah
FROM pasien
WHERE hasil_ai != ''
GROUP BY hasil_ai
ORDER BY jumlah DESC
LIMIT 1");

$d_penyakit = mysqli_fetch_assoc($q_penyakit);

$penyakit_terbanyak = $d_penyakit['hasil_ai'] ?? '-';

/* =========================
DATA PASIEN TERBARU
========================= */

$q_terbaru = mysqli_query($conn,
"SELECT * FROM pasien
ORDER BY id DESC
LIMIT 5");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
display:flex;
background:#f3f5fb;
min-height:100vh;
}

/* ==================
SIDEBAR
================== */

.sidebar{

width:250px;
background:#9EB1E6;

padding:20px 15px;

display:flex;
flex-direction:column;
justify-content:space-between;

}

.profile{
text-align:center;
}

.profile img{

width:95px;
height:95px;

border-radius:50%;

object-fit:cover;

margin-bottom:10px;

border:4px solid white;

}

.nama{

font-size:16px;
font-weight:bold;

}

.jabatan{

font-size:13px;
color:#333;

margin-top:5px;

}

.menu{

margin-top:30px;

}

.menu button{

width:100%;

padding:15px;

border:none;

background:white;

margin-bottom:12px;

border-radius:12px;

cursor:pointer;

font-size:14px;
font-weight:bold;

transition:0.3s;

}

.menu button:hover{

background:#dce5ff;

transform:translateX(3px);

}

.logout{

background:#f45252;

padding:14px;

text-align:center;

border-radius:10px;

cursor:pointer;

color:white;

font-weight:bold;

transition:0.3s;

}

.logout:hover{

background:#d93636;

}

/* ==================
CONTENT
================== */

.content{

flex:1;

}

/* HEADER */

.header{

height:70px;

background:white;

padding:0 30px;

font-size:24px;
font-weight:bold;

display:flex;
justify-content:space-between;
align-items:center;

box-shadow:0 2px 8px rgba(0,0,0,0.08);

}

/* MAIN */

.main{

padding:25px;

}

.sapaan{

font-size:20px;

margin-bottom:25px;

font-weight:bold;

color:#333;

}

/* ==================
CARD AREA
================== */

.card-area{

display:flex;

gap:25px;

flex-wrap:wrap;

margin-bottom:30px;

}

.card{

width:230px;
height:130px;

background:white;

border-radius:18px;

padding:20px;

display:flex;
justify-content:center;
align-items:center;

text-align:center;

box-shadow:0 5px 15px rgba(0,0,0,0.08);

transition:0.3s;

}

.card:hover{

transform:translateY(-5px);

}

.card h2{

font-size:38px;
color:#4B6BFB;

margin-bottom:8px;

}

.card h3{

font-size:22px;
color:#4B6BFB;

margin-bottom:8px;

}

.card p{

font-size:14px;
color:#666;

}

/* ==================
TABLE
================== */

.table-box{

background:white;

padding:20px;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,0.08);

overflow-x:auto;

}

.table-title{

font-size:18px;
font-weight:bold;

margin-bottom:15px;

color:#333;

}

table{

width:100%;

border-collapse:collapse;

}

table th{

background:#eef2ff;

padding:14px;

text-align:left;

font-size:14px;

color:#333;

}

table td{

padding:14px;

border-bottom:1px solid #eee;

font-size:14px;

}

.badge{

background:#4B6BFB;

color:white;

padding:6px 12px;

border-radius:20px;

font-size:12px;

display:inline-block;

}

@media(max-width:900px){

.sidebar{
display:none;
}

.card{
width:100%;
}

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div>

<div class="profile">

<img src="img/icon profil.jpg">

<div class="nama">

<?php echo $user['nama']; ?>

</div>

<div class="jabatan">

<?php echo $user['jabatan']; ?>

</div>

</div>

<div class="menu">

<button onclick="window.location.href='pasien.php'">

Registrasi Pasien

</button>

<button onclick="window.location.href='data_pasien.php'">

Data Pasien

</button>

<button onclick="window.location.href='laporan.php'">

Laporan

</button>

</div>

</div>

<div
class="logout"
onclick="window.location='logout.php'">

⭕ Log Out

</div>

</div>

<!-- CONTENT -->

<div class="content">

<div class="header">

<div>Dashboard Rekam Medis AI</div>

<div>
PoltekesCare
</div>

</div>

<div class="main">

<div class="sapaan">

Hallo, <?php echo $user['nama']; ?> 👋

</div>

<!-- CARD -->

<div class="card-area">

<div class="card">

<div>

<h2><?= $total_pasien; ?></h2>

<p>Total Pasien</p>

</div>

</div>

<div class="card">

<div>

<h2><?= $total_ai; ?></h2>

<p>Total Prediksi AI</p>

</div>

</div>

<div class="card">

<div>

<h3><?= $penyakit_terbanyak; ?></h3>

<p>Penyakit Terbanyak</p>

</div>

</div>

</div>

<!-- TABLE -->

<div class="table-box">

<div class="table-title">

Pasien Terbaru

</div>

<table>

<tr>

<th>No RM</th>
<th>Nama</th>
<th>Diagnosa AI</th>

</tr>

<?php while($p = mysqli_fetch_assoc($q_terbaru)){ ?>

<tr>

<td>
<?= $p['no_rm']; ?>
</td>

<td>
<?= $p['nama']; ?>
</td>

<td>

<span class="badge">

<?= $p['hasil_ai']; ?>

</span>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>