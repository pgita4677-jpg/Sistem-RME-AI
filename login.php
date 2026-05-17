<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{

height:100vh;

display:flex;
justify-content:center;
align-items:center;

background-image:url(
'img/login.jpg'
);

background-size:cover;
background-position:center;

}

/* CARD */

.login-box{

width:420px;

background:#f6f6f6;

padding:30px;

border-radius:15px;

box-shadow:
0 5px 15px rgba(0,0,0,.2);

}

/* HEADER */

.top{

display:flex;
align-items:center;

gap:15px;

margin-bottom:25px;
}

.logo img{

width:70px;

height:auto;

object-fit:contain;

}

.title h1{

font-size:24px;
margin-bottom:2px;

}

.title p{

font-size:12px;
color:#444;

}

/* LABEL */

label{

display:block;

margin-bottom:8px;
margin-top:15px;

font-weight:bold;
font-size:14px;

}

/* INPUT */

.input-box{

position:relative;

}

input{

width:100%;
padding:15px;

border:1px solid #999;

border-radius:6px;

outline:none;

font-size:13px;

}

.eye{

position:absolute;

right:15px;
top:15px;

cursor:pointer;

font-size:14px;

}

/* BUTTON */

button{

display:block;

margin:35px auto 10px;

width:140px;
height:45px;

border:none;

background:#98AEE7;

border-radius:12px;

font-size:28px;
font-weight:bold;

cursor:pointer;

}

button:hover{

background:#7894da;

}

.small{

font-size:11px;
color:#666;

margin-top:10px;

}

</style>

</head>


<body>


<div class="login-box">


<div class="top">

<div class="logo">

<img
src="img/logo.png"
alt="Logo">

</div>


<div class="title">

<h1>User Login</h1>

<p>PoltekesCare</p>

</div>

</div>



<form action="proses_login.php" method="POST">

<label>Email</label>

<input
type="email"

id="email"
name="email"

placeholder=
"Masukkan Email"

required>



<label>Password</label>


<div class="input-box">

<input

type="password"

id="password"
name="password"

placeholder=
"Masukkan Password"

required>

<span
class="eye"

onclick=
"lihatPassword()">

👁

</span>

</div>



<button type="submit">

Sign In

</button>


<p class="small">

*Lupa password

</p>

</form>

</div>



<script>

function lihatPassword(){

let pass =
document.getElementById("password");


if(pass.type==="password"){

pass.type="text";

}else{

pass.type="password";

}

}

</script>


</body>
</html>