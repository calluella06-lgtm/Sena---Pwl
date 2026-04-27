<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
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
        <h4 class="mb-0">Edit Data Mahasiswa</h4>
    </div>

    <div class="form-box shadow">
        <form action="{{ action([App\Http\Controllers\MahasiswaController::class, 'update'], $mahasiswa->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="fullname" class="form-control" value="{{ $mahasiswa->fullname }}">
            </div>

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="NIM" class="form-control" value="{{ $mahasiswa->NIM }}">
            </div>

            <div class="mb-3">
                <label class="form-label">NIDN</label>
                <input type="text" name="NIDN" class="form-control" value="{{ $mahasiswa->NIDN }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" value="{{ $mahasiswa->tempat_lahir }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" value="{{ $mahasiswa->tanggal_lahir }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control">{{ $mahasiswa->alamat }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('mahasiswa') }}" class="btn btn-secondary">Kembali</a>
                <div>
                    <button type="reset" class="btn btn-warning">Reset</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>

        </form>
    </div>

</div>

</body>
</html>