<!DOCTYPE html>
<html>
<head>
    <title>Data Jurusan</title>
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
        <h3 class="mb-0">Data Jurusan</h3>
        <a href="{{ url('jurusan/create') }}" class="btn btn-light">+ Tambah Data</a>
    </div>

    <div class="table-container shadow">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary">
                    <th>No</th>
                    <th>Nama Jurusan</th>
                    <th>Kode Jurusan</th>
                    <th>Ketua Jurusan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($jurusan as $j)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $j->nama_jurusan }}</td>
                    <td>{{ $j->kode_jurusan }}</td>
                    <td>{{ $j->ketua_jurusan }}</td>
                    <td class="text-center">
                        <a href="{{ url('jurusan/'.$j->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ url('jurusan/'.$j->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>

        </table>
    </div>

</div>

</body>
</html>