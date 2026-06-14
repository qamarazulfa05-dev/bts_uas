<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BTS Fan Gallery</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background: linear-gradient(135deg, #7b2cbf, #9d4edd);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container{
            background: white;
            width: 90%;
            max-width: 800px;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h1{
            color: #7b2cbf;
            margin-bottom: 10px;
        }

        p{
            color: #666;
            margin-bottom: 30px;
        }

        .menu{
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card{
            width: 250px;
            padding: 25px;
            background: #f8f4ff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-5px);
        }

        .card h2{
            color: #7b2cbf;
            margin-bottom: 10px;
        }

        .card p{
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn{
            display: inline-block;
            padding: 10px 20px;
            background: #7b2cbf;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn:hover{
            background: #5a189a;
        }

        .footer{
            margin-top: 30px;
            color: #777;
            font-size: 14px;
        }

        @media(max-width:768px){
            .menu{
                flex-direction: column;
                align-items: center;
            }

            .card{
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💜 BTS Fan Gallery 💜</h1>
    <p>Selamat Datang di Website BTS Fan Gallery. Aplikasi ini digunakan untuk mengelola data member BTS dan galeri foto BTS.</p>

    <div class="menu">
        <div class="card">
            <h2>👤 Data Member BTS</h2>
            <p>Kelola informasi member BTS seperti nama, posisi, umur, dan foto.</p>

            <a href="{{ route('members.index') }}" class="btn">Buka Data Member</a>
        </div>

        <div class="card">
            <h2>🖼️ Data Gallery BTS</h2>
            <p>Kelola galeri foto BTS beserta judul dan deskripsinya.</p>

            <a href="{{ route('galleries.index') }}" class="btn">Buka Gallery</a>
        </div>
    </div>

    <div class="footer">BTS Fan Gallery © 2026</div>
</div>

</body>
</html>