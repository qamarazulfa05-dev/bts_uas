<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gallery BTS</title>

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

        .preview{
            text-align: center;
            margin-bottom: 15px;
        }

        .preview img{
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ddd;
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

        @media(max-width:768px){
            .container{
                width: 90%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🖼️ Edit Gallery BTS</h1>
    <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @if($gallery->gambar)
        <div class="preview">
            <img src="{{ asset('uploads/'.$gallery->gambar) }}" alt="Gambar Gallery"></div>
        @endif
        <label>Member BTS</label>
        <select name="member_id" required>
            @foreach($members as $member)
                <option value="{{ $member->id }}"
                    {{ $gallery->member_id == $member->id ? 'selected' : '' }}>
                    {{ $member->nama }}
                </option>
            @endforeach
        </select>
        <label>Judul Gallery</label>
        <input type="text"
               name="judul"
               value="{{ $gallery->judul }}"
               required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required>{{ $gallery->deskripsi }}</textarea>

        <label>Ganti Gambar (Opsional)</label>
        <input type="file"
               name="gambar"
               accept="image/*">

        <div class="button-group">
            <button type="submit" class="btn btn-update">Update</button>
            <a href="{{ route('galleries.index') }}" class="btn btn-kembali">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>