<?php

include "koneksi.php";

$nama = $_POST['nama'];
$jabatan = $_POST['jabatan'];
$spesialis = $_POST['spesialis'];
$telepon = $_POST['telepon'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$verifikasi = $_POST['verifikasi'];

/* cek password */

if($password != $verifikasi){

echo "

<script>

alert('Password tidak sama');

window.location='registrasi.php';

</script>

";

exit;

}

/* simpan database */

mysqli_query($conn, "

INSERT INTO user
(
nama,
jabatan,
spesialis,
telepon,
email,
username,
password
)

VALUES
(
'$nama',
'$jabatan',
'$spesialis',
'$telepon',
'$email',
'$username',
'$password'
)

");

/* redirect */

echo "

<script>

alert('Registrasi berhasil');

window.location='login.php';

</script>

";

?>