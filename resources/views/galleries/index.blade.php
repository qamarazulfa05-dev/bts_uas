<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Gallery BTS</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background-color: #f3f0ff;
            padding: 30px;
        }

        .container{
            max-width: 1300px;
            margin: auto;
        }

        h1{
            text-align: center;
            color: #7b2cbf;
            margin-bottom: 25px;
        }

        .top-menu{
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn{
            text-decoration: none;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-dashboard{
            background: #6c757d;
        }

        .btn-dashboard:hover{
            background: #545b62;
        }

        .btn-tambah{
            background: #7b2cbf;
        }

        .btn-tambah:hover{
            background: #5a189a;
        }

        .table-container{
            background: white;
            border-radius: 15px;
            overflow-x: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        th{
            background: #7b2cbf;
            color: white;
            padding: 15px;
        }

        td{
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:hover{
            background-color: #f8f4ff;
        }

        .gambar{
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ddd;
        }

        .deskripsi{
            max-width: 300px;
            text-align: left;
        }

        .aksi{
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .edit,
        .hapus{
            width: 90px;
            height: 40px;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .edit{
            background: orange;
        }

        .hapus{
            background: red;
        }

        .footer{
            text-align: center;
            margin-top: 20px;
            color: #777;
        }

        @media(max-width:768px){

            body{
                padding: 15px;
            }

            .top-menu{
                flex-direction: column;
            }

            .btn{
                text-align: center;
            }

            .aksi{
                flex-direction: column;
                align-items: center;
            }

            .deskripsi{
                max-width: 200px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🖼️ Data Gallery BTS 💜</h1>
    <div class="top-menu">
        <a href="/" class="btn btn-dashboard">🏠 Dashboard</a>
        <a href="{{ route('galleries.create') }}" class="btn btn-tambah">➕ Tambah Gallery</a>
    </div>
    <div class="table-container">
        <table>
            <tr>
                <th>No</th>
                <th>Member BTS</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
            @foreach($galleries as $gallery)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    {{ $gallery->member->nama ?? '-' }}
                </td>
                <td>
                    {{ $gallery->judul }}
                </td>
                <td class="deskripsi">
                    {{ $gallery->deskripsi }}
                </td>
                <td>
                    @if($gallery->gambar)
                        <img src="{{ asset('uploads/'.$gallery->gambar) }}"
                             class="gambar">
                    @else
                        Tidak Ada Gambar
                    @endif
                </td>
                <td>
                    <div class="aksi">
                        <a href="{{ route('galleries.edit',$gallery->id) }}" class="edit">Edit</a>
                        <form action="{{ route('galleries.destroy',$gallery->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="hapus">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    <div class="footer">BTS Fan Gallery © 2026</div>
</div>

</body>
</html>