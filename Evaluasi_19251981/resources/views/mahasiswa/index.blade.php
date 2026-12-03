<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px 40px;
        }

        h2 {
            margin-bottom: 20px;
            justify-content: center;
        }

        .tambah {
            display: inline-block;
            padding: 9px 15px;
            background-color: #eee;
            color: rgb(26, 2, 2);
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #eee;
            text-align: center;
        }

    </style>
</head>
<body>

    <a href="{{ route('mahasiswa.create') }}" class="tambah">
        + Tambah Mahasiswa
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Whatsapp</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mahasiswa as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->NIM }}</td>
                    <td>{{ $data->Nama }}</td>
                    <td>{{ $data->Alamat }}</td>
                    <td>{{ $data->Jenis_Kelamin }}</td>
                    <td>{{ $data->Agama }}</td>
                    <td>{{ $data->Whatsapp }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">
                        Belum ada data mahasiswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>