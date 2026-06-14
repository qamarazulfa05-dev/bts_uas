<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Member BTS</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f3f0ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container{
            background: white;
            width: 500px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        h1{
            text-align: center;
            color: #7b2cbf;
            margin-bottom: 25px;
        }

        label{
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input{
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .btn{
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-simpan{
            background: #7b2cbf;
        }

        .btn-simpan:hover{
            background: #5a189a;
        }

        .btn-kembali{
            background: #6c757d;
        }

        .btn-kembali:hover{
            background: #545b62;
        }

        .button-group{
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💜 Tambah Member BTS</h1>
    <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Member</label>
        <input type="text" name="nama" required>

        <label>Posisi</label>
        <input type="text" name="posisi" required>

        <label>Umur</label>
        <input type="number" name="umur" required>

        <label>Foto Member</label>
        <input type="file" name="foto">

        <div class="button-group">
            <button type="submit" class="btn btn-simpan">Simpan</button>
            <a href="{{ route('members.index') }}" class="btn btn-kembali">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>