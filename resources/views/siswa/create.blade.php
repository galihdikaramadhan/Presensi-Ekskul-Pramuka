<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow rounded">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Form Tambah Data Siswa</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('siswa.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" id="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" name="kelas" class="form-control" id="kelas" required>
                    </div>

                    <div class="mb-3">
                        <label for="sangga" class="form-label">Sangga</label>
                        <input type="text" name="sangga" class="form-control" id="sangga" required>
                    </div>

                    <div class="mb-3">
                        <label for="rfid" class="form-label">RFID</label>
                        <input type="text" name="rfid" class="form-control" id="rfid" required>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="/" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (opsional, kalau butuh dropdown/modal) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
