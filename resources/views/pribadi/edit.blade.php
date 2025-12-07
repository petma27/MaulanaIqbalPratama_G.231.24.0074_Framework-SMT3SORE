<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pribadi Mahasiswa</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-2">

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left mb-2">
                <h2>Edit Data Pribadi Mahasiswa</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('pribadi.index') }}">Back</a>
            </div>
        </div>
    </div>

    <form action="{{ route('pribadi.update', $pribadi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6">
                <div class="form-group">
                    <strong>NIK:</strong>
                    <input type="text" name="nik" value="{{ $pribadi->nik }}" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <strong>Nama Mahasiswa:</strong>
                    <input type="text" name="nama_mahasiswa" value="{{ $pribadi->nama_mahasiswa }}" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <strong>Tempat Lahir:</strong>
                    <input type="text" name="tempat_lahir" value="{{ $pribadi->tempat_lahir }}" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <strong>Tanggal Lahir:</strong>
                    <input type="date" name="tanggal_lahir" value="{{ $pribadi->tanggal_lahir }}" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-success ml-3">Update</button>

        </div>
    </form>

</div>

</body>
</html>
