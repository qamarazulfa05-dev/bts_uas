<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member BTS</title>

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

        .foto-preview{
            text-align: center;
            margin-bottom: 15px;
        }

        .foto-preview img{
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ddd;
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

        .btn-update{
            background: #7b2cbf;
        }

        .btn-update:hover{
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
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        @media(max-width: 600px){
            .container{
                width: 90%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💜 Edit Member BTS</h1>
    <form action="{{ route('members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if($member->foto)
        <div class="foto-preview">
            <img src="{{ asset('uploads/'.$member->foto) }}" alt="Foto Member">
        </div>
        @endif

        <label>Nama Member</label>
        <input type="text" name="nama" value="{{ $member->nama }}" required>

        <label>Posisi</label>
        <input type="text" name="posisi" value="{{ $member->posisi }}" required>

        <label>Umur</label>
        <input type="number" name="umur" value="{{ $member->umur }}" required>

        <label>Ganti Foto (Opsional)</label>
        <input type="file" name="foto">

        <div class="button-group">
            <button type="submit" class="btn btn-update">Update</button>
            <a href="{{ route('members.index') }}" class="btn btn-kembali">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>