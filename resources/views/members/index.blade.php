<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Member BTS</title>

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
            max-width: 1200px;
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
            overflow-x: auto;
            background: white;
            border-radius: 15px;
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

        .foto{
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ddd;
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
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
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
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💜 Data Member BTS 💜</h1>
    <div class="top-menu">
        <a href="/" class="btn btn-dashboard">🏠 Dashboard</a>
        <a href="{{ route('members.create') }}" class="btn btn-tambah">➕ Tambah Member</a>
    </div>
    <div class="table-container">
        <table>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Posisi</th>
                <th>Umur</th>
                <th>Aksi</th>
            </tr>

            @foreach($members as $member)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($member->foto)
                        <img src="{{ asset('uploads/'.$member->foto) }}"
                             class="foto">
                    @else
                        Tidak Ada Foto
                    @endif
                </td>
                <td>{{ $member->nama }}</td>
                <td>{{ $member->posisi }}</td>
                <td>{{ $member->umur }} Tahun</td>
                <td>
                    <div class="aksi">
                        <a href="{{ route('members.edit',$member->id) }}" class="edit">Edit</a>
                        <form action="{{ route('members.destroy',$member->id) }}" method="POST">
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