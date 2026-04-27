<!DOCTYPE html>
<html>
<head>
    <title>Tambah Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
        }
        .form-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }
        .header-box {
            background: #ff43ca;
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="header-box">
        <h4 class="mb-0">Tambah Dosen</h4>
    </div>

    <div class="form-box shadow">
        <form action="{{ url('dosen') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Dosen</label>
                <input type="text" name="nama_dosen" class="form-control" placeholder="Masukkan nama dosen">
            </div>

            <div class="mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control" placeholder="Masukkan NIP">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" placeholder="Masukkan alamat"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('dosen') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-success">Simpan</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>