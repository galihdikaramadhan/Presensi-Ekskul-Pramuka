<!DOCTYPE html>
<html>
<head>
    <title>Import Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Import Data Siswa</h3>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('siswa.import') }}" enctype="multipart/form-data" method="POST">
        @csrf
        <div class="mb-3">
            <label>Pilih file Excel</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button class="btn btn-primary">Import</button>
    </form>
</div>
</body>
</html>
