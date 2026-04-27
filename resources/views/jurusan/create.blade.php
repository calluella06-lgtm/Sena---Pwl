<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jurusan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
        }
        .header-box {
            background: #ff43ca;
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }
        .form-box {
            background: white;
            padding: 25px;
            border-radius: 0 0 12px 12px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="header-box">
        <h4 class="mb-0">Tambah Jurusan</h4>
    </div>

    <div class="form-box shadow">
        <form action="{{ url('jurusan') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control" placeholder="Masukkan nama jurusan">
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Jurusan</label>
                <input type="text" name="kode_jurusan" class="form-control" placeholder="Masukkan kode">
            </div>

            <div class="mb-3">
                <label class="form-label">Ketua Jurusan</label>
                <input type="text" name="ketua_jurusan" class="form-control" placeholder="Masukkan ketua jurusan">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('jurusan') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-success">Simpan</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>