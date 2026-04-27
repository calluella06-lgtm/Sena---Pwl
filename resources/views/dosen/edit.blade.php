<!DOCTYPE html>
<html>
<head>
    <title>Edit Dosen</title>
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
            background: #f59e0b;
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="header-box">
        <h4 class="mb-0">Edit Dosen</h4>
    </div>

    <div class="form-box shadow">
        <form action="{{ url('dosen/'.$dosen->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Dosen</label>
                <input type="text" name="nama_dosen" class="form-control" value="{{ $dosen->nama_dosen }}">
            </div>

            <div class="mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control" value="{{ $dosen->nip }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control">{{ $dosen->alamat }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('dosen') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary">Update</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>