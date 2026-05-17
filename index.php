<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PoltekesCare</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#f1f1f1;
            font-family:Arial, Helvetica, sans-serif;
        }

        .container{
            width:100%;
            height:100vh;


            background-image:url('img/home.jpg');
            background-size:cover;
            background-position:center;

            position:relative;
            overflow:hidden;
        }

        .overlay{
            width:100%;
            height:100%;

            background:rgba(190, 200, 220, 0.45);

            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
        }

        h1{
            font-size:85px;
            color:white;

            font-family:Georgia, serif;

            margin-bottom:40px;

            text-shadow:
            2px 2px 0 #5b6170,
            4px 4px 10px rgba(0,0,0,0.3);
        }

        .button-group{
            display:flex;
            gap:40px;
        }

        .btn{
            width:170px;
            padding:14px 0;

            background:#dfe7ff;

            border:2px solid #8d96b5;

            border-radius:14px;

            text-align:center;

            text-decoration:none;
            color:black;

            font-size:22px;
            font-weight:bold;

            box-shadow:0 3px 5px rgba(0,0,0,0.2);

            transition:0.3s;
        }

        .btn:hover{
            background:#b9cbff;
            transform:scale(1.05);
        }

        .home{
            position:absolute;
            top:5px;
            left:8px;

            font-size:12px;
            color:#666;
        }

    </style>

</head>
<body>

    <div class="home">Home</div>

    <div class="container">

        <div class="overlay">

            <h1>PoltekesCare</h1>

            <div class="button-group">

                <a href="login.php" class="btn">
                    Login
                </a>

                <a href="registrasi.php" class="btn">
                    Registrasi
                </a>

            </div>

        </div>

    </div>

</body>
</html>