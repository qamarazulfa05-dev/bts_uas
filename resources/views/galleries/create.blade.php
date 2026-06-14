<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Gallery BTS</title>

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
            width: 550px;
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
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input,
        select,
        textarea{
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        textarea{
            resize: vertical;
            height: 120px;
        }

        .button-group{
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }

        .btn{
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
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

        @media(max-width:768px){
            .container{
                width: 90%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🖼️ Tambah Gallery BTS</h1>
    <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Member BTS</label>
        <select name="member_id" required>
            <option value="">-- Pilih Member BTS --</option>

            @foreach($members as $member)
                <option value="{{ $member->id }}">
                    {{ $member->nama }}
                </option>
            @endforeach
        </select>

        <label>Judul Gallery</label>
        <input type="text"
               name="judul"
               placeholder="Masukkan judul gallery"
               required>

        <label>Deskripsi</label>
        <textarea name="deskripsi"
                  placeholder="Masukkan deskripsi gallery"
                  required></textarea>

        <label>Upload Gambar</label>
        <input type="file"
               name="gambar"
               accept="image/*"
               required>

        <div class="button-group">
            <button type="submit" class="btn btn-simpan">Simpan</button>
            <a href="{{ route('galleries.index') }}" class="btn btn-kembali">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>