<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Portfolio Kartika</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:linear-gradient(135deg,#ffd6e7,#ffc2dc);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .card{
            background:white;
            width:420px;
            padding:40px;
            border-radius:25px;
            text-align:center;
            box-shadow:0 15px 40px rgba(0,0,0,0.1);
        }

        .profile img{
            width:130px;
            height:130px;
            border-radius:50%;
            object-fit:cover;
            border:5px solid #ff5f9e;
        }

        h1{
            margin-top:20px;
            color:#ff4f93;
            font-size:38px;
        }

        h3{
            margin-top:10px;
            color:#555;
            font-weight:normal;
        }

        p{
            margin-top:20px;
            line-height:1.8;
            color:#666;
        }

        .btn{
            display:inline-block;
            margin-top:25px;
            padding:13px 30px;
            background:#ff4f93;
            color:white;
            text-decoration:none;
            border-radius:12px;
            transition:0.3s;
            font-weight:bold;
        }

        .btn:hover{
            background:#ff2d7f;
        }

        .social{
            margin-top:30px;
        }

        .social a{
            text-decoration:none;
            margin:0 10px;
            color:#ff4f93;
            font-weight:bold;
        }

        .skills{
            margin-top:25px;
        }

        .skills span{
            display:inline-block;
            background:#ffe3ef;
            color:#ff4f93;
            padding:8px 15px;
            border-radius:20px;
            margin:5px;
            font-size:14px;
        }

    </style>

</head>
<body>

    <div class="card">

        <div class="profile">
            <img src="https://i.pinimg.com/736x/57/e5/0d/57e50dff4fcb64e0d40f5ef4f36d3b63.jpg">
        </div>

        <h1>Kartika 👋</h1>

        <h3>Mahasiswa Multimedia Broadcasting</h3>

        <p>
            Halo! Saya Kartika. Saya suka dunia desain,
            multimedia, fotografi, videografi,
            dan sedang belajar membuat website
            menggunakan Laravel.
        </p>

        <div class="skills">
            <span>Photography</span>
            <span>Videography</span>
            <span>Design</span>
            <span>Laravel</span>
            <span>Editing</span>
        </div>

        <a href="#" class="btn">Lihat Portfolio</a>

        <div class="social">
            <a href="#">Instagram</a>
            <a href="#">TikTok</a>
            <a href="#">YouTube</a>
        </div>

    </div>

</body>
</html>