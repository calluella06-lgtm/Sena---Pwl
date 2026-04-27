<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
        }
        .header-box {
            background: #ff43ca;
            color: white;
            padding: 20px;
            border-radius: 12px;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-top: -20px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="header-box d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Data Mata Kuliah</h3>
        <a href="{{ url('matakuliah/create') }}" class="btn btn-light">+ Tambah Data</a>
    </div>

    <div class="table-container shadow">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary text-center">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kode</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($matakuliah as $m)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $m->nama_matkul }}</td>
                    <td>{{ $m->kode_matkul }}</td>
                    <td>{{ $m->sks }}</td>
                    <td class="text-center">
                        <a href="{{ url('matakuliah/'.$m->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ url('matakuliah/'.$m->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach

            @if(count($matakuliah) == 0)
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data</td>
                </tr>
            @endif

            </tbody>
        </table>
    </div>

</div>

</body>
</html>