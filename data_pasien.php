<?php
include "koneksi.php";

/* =========================
AMBIL DATA PASIEN
========================= */
$query = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Pasien</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f2f2f2;
}

/* =========================
HEADER
========================= */

.header{

height:60px;
background:#9EB1E6;

display:flex;
align-items:center;
justify-content:space-between;

padding:0 20px;

}

.header-left{

display:flex;
align-items:center;
gap:10px;

font-size:18px;
font-weight:bold;

}

.back{

font-size:24px;
cursor:pointer;

}

.header-title{

font-size:18px;
font-weight:bold;

}

/* =========================
CONTAINER
========================= */

.container{
padding:25px;
}

/* =========================
TOP FILTER
========================= */

.top-filter{

display:flex;
justify-content:space-between;
align-items:center;

margin-bottom:20px;

}

.filter-area{

display:flex;
gap:10px;

}

select{

padding:6px 10px;
border:1px solid #ccc;
border-radius:4px;
background:white;

}

/* =========================
ICON AREA
========================= */

.icon-area{

display:flex;
gap:15px;

font-size:24px;

cursor:pointer;

}

/* =========================
TABLE
========================= */

.table-box{

background:white;

border:1px solid #333;

overflow-x:auto;

}

table{

width:100%;
border-collapse:collapse;

}

table th{

background:#f7f7f7;

padding:12px;

border:1px solid #333;

text-align:left;

font-size:14px;

}

table td{

padding:12px;

border:1px solid #333;

font-size:14px;

}

.no{
width:50px;
text-align:center;
}

/* =========================
PAGINATION
========================= */

.pagination{

display:flex;
justify-content:flex-end;
align-items:center;

gap:10px;

margin-top:20px;

font-size:14px;

}

.page{

padding:5px 10px;
border-radius:4px;
cursor:pointer;

}

.active{

background:black;
color:white;

}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">

<div class="header-left">

<div
class="back"
onclick="window.location='dashboard.php'">

←

</div>

<div>

Dashboard

</div>

</div>

<div class="header-title">

Data Pasien

</div>

<div></div>

</div>

<!-- CONTAINER -->

<div class="container">

<!-- FILTER -->

<div class="top-filter">

<div class="filter-area">

<select>
<option>Sep</option>
<option>Oct</option>
<option>Nov</option>
</select>

<select>
<option>2025</option>
<option>2026</option>
</select>

</div>

<div class="icon-area">

<div title="Refresh">↻</div>

<div title="Save">💾</div>

<div title="Print"
onclick="window.print()">

🖨

</div>

</div>

</div>

<!-- TABLE -->

<div class="table-box">

<table>

<tr>

<th class="no">No.</th>
<th>No. RM</th>
<th>Nama</th>
<th>Tanggal Masuk</th>
<th>Diagnosa</th>

</tr>

<?php
$no = 1;

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

<td class="no">
<?= $no++; ?>
</td>

<td>
<?= $data['no_rm']; ?>
</td>

<td>
<?= $data['nama']; ?>
</td>

<td>
<?= date('d M Y', strtotime($data['created_at'])); ?>
</td>

<td>
<?= $data['hasil_ai']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

<!-- PAGINATION -->

<div class="pagination">

<div>‹ Previous</div>

<div class="page active">1</div>
<div class="page">2</div>
<div class="page">3</div>

<div>...</div>

<div class="page">67</div>
<div class="page">68</div>

<div>Next ›</div>

</div>

</div>

</body>
</html>