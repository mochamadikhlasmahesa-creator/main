<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 24px;
            margin: 20px 40px;
        }

        h2 {
            font-size: 32px;
            margin-bottom: 35px;
        }

        table {
            border-collapse: collapse;
        }

        td {
            padding: 4px 5px;
        }

        input, textarea, select {
            font-size: 20px;
            padding: 5px;
            box-sizing: border-box;
        }

        input[type="text"],
        input[type="number"] {
            width: 300px;
            height: 35px;
        }

        textarea {
            width: 270px;
            height: 65px;
        }

        input[type="radio"] {
            width: 22px;
            height: 22px;
            vertical-align: middle;
        }

        button {
            font-size: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <h2>Input Data Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <table>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td>
                    <input type="text" name="nim" maxlengh ="12"required>
                </td>
            </tr>

            <tr>
                <td>Nama</td>
                <td>:</td>
                <td>
                    <input type="text" name="nama" required maxlength="255">
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>
                    <textarea name="alamat" required></textarea>
                </td>
            </tr>

            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                    <input type="radio" name="jenis_kelamin"
                           value="Laki-laki" required> Laki-laki

                    <input type="radio" name="jenis_kelamin"
                           value="Perempuan"> Perempuan
                </td>
            </tr>

            <tr>
                <td>Agama</td>
                <td>:</td>
                <td>
                    <select name="agama" required>
                        <option value="">PILIH</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Konghucu">Konghucu</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Whatsapp</td>
                <td>:</td>
                <td>
                    <input type="number" name="whatsapp" required>
                </td>
            </tr>
        </table>

        <button type="submit">SIMPAN</button>
        <button type="reset">BATAL</button>

    </form>

</body>
</html>