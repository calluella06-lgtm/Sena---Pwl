<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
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
        .btn-custom {
            background: #ff43ca;
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background: #ff43ca;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="header-box d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Data Dosen</h3>
        <a href="{{ url('dosen/create') }}" class="btn btn-light">
            + Tambah Data
        </a>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow">
        <table class="table align-middle table-hover">
            <thead>
                <tr class="text-secondary">
                    <th>No</th>
                    <th>Nama Dosen</th>
                    <th>NIP</th>
                    <th>Alamat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($dosen as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $d->nama_dosen }}</td>
                    <td>{{ $d->nip }}</td>
                    <td>{{ $d->alamat }}</td>
                    <td class="text-center">

                        <a href="{{ url('dosen/'.$d->id.'/edit') }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ url('dosen/'.$d->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>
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