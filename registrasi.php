<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Registrasi</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

body{
background:white;
}

/* ===== HEADER ===== */

.header{

height:28px;
background:#9eb1e6;

position:relative;

display:flex;
justify-content:center;
align-items:center;

font-size:14px;

}

.home{

position:absolute;
left:6px;

text-decoration:none;
color:black;

font-size:12px;
}

/* ===== BOX FORM ===== */

.container{

width:82%;
height:auto;

background:#ececec;

margin:38px auto;

padding:20px 10px 25px 10px;

border-radius:6px;

}

/* setiap baris */

.form-group{

display:flex;
align-items:center;

margin-bottom:10px;
}

/* label kiri */

label{

width:160px;

font-size:14px;

margin-left:10px;
}

/* input */

input{

width:195px;
height:28px;

padding-left:10px;

border:1px solid #999;
border-radius:8px;

outline:none;

font-size:11px;

background:white;

}

input::placeholder{

color:#b5b5b5;

}

/* tombol save */

.btn-area{

display:flex;
justify-content:flex-end;

padding-right:8px;
margin-top:-5px;

}

button{

width:74px;
height:28px;

border:none;

background:#4f7df0;

border-radius:8px;

font-size:12px;

cursor:pointer;

}

button:hover{

background:#3565d6;
color:white;

}

</style>

</head>

<body>


<div class="header">

<a href="index.php"
class="home">

← Home

</a>

Registrasi

</div>



<div class="container">


<form action="simpan_user.php" method="POST">


<div class="form-group">

<label>Nama</label>

<input
type="text"
id="nama"
name="nama"

placeholder="Nama Lengkap"

required>

</div>



<div class="form-group">

<label>Jabatan</label>

<input
type="text"
id="jabatan"
name="jabatan"

placeholder="Dokter/Petugas Rekam Medis"

required>

</div>



<div class="form-group">

<label>Spesialis</label>

<input
type="text"
id="spesialis"
name="spesialis"

placeholder="Dokter Wajib diisi">

</div>



<div class="form-group">

<label>No. Telepon</label>

<input
type="text"
id="telepon"
name="telepon"

placeholder="No. Telepon"

required>

</div>



<div class="form-group">

<label>Email</label>

<input
type="email"
id="email"
name="email"

placeholder="Email"

required>

</div>



<div class="form-group">

<label>User</label>

<input
type="text"
id="username"
name="username"

placeholder="User"

required>

</div>



<div class="form-group">

<label>Password</label>

<input
type="password"
id="password"
name="password"

placeholder="Password"

required>

</div>



<div class="form-group">

<label>Verifikasi Password</label>

<input
type="password"
id="verifikasi"
name="verifikasi"

placeholder="Ulangi Password"

required>

</div>




<div class="btn-area">

<button type="submit">

Save

</button>

</div>



</form>

</div>

</body>
</html>