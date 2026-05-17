<?php

session_start();

include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query(

$conn,

"SELECT * FROM user
WHERE email='$email'
AND password='$password'"

);

$data = mysqli_fetch_assoc($query);

if($data){

$_SESSION['user'] = $data;

echo "

<script>

alert('Login berhasil');

window.location='dashboard.php';

</script>

";

}else{

echo "

<script>

alert('Email atau Password salah');

window.location='login.php';

</script>

";

}

?>