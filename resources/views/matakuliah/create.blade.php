<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mata Kuliah</title>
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
        <h4 class="mb-0">Tambah Mata Kuliah</h4>
    </div>

    <div class="form-box shadow">
        <form action="{{ url('matakuliah') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Mata Kuliah</label>
                <input type="text" name="nama_matkul" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Mata Kuliah</label>
                <input type="text" name="kode_matkul" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">SKS</label>
                <input type="number" name="sks" class="form-control">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('matakuliah') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-success">Simpan</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>