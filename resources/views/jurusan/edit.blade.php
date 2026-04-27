<!DOCTYPE html>
<html>
<head>
    <title>Edit Jurusan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
        }
        .header-box {
            background: #f59e0b;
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
        <h4 class="mb-0">Edit Jurusan</h4>
    </div>

    <div class="form-box shadow">
        <form action="{{ url('jurusan/'.$jurusan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control" value="{{ $jurusan->nama_jurusan }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Jurusan</label>
                <input type="text" name="kode_jurusan" class="form-control" value="{{ $jurusan->kode_jurusan }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Ketua Jurusan</label>
                <input type="text" name="ketua_jurusan" class="form-control" value="{{ $jurusan->ketua_jurusan }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('jurusan') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary">Update</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>