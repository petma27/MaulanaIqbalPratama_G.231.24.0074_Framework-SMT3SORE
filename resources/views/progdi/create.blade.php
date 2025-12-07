@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Program Studi</h2>
    <form action="{{ route('progdi.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Program Studi</label>
            <input type="text" name="nm_progdi" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Fakultas</label>
            <input type="text" name="nm_fakultas" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Simpan</button>
        <a href="{{ route('progdi.index') }}" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
@endsection
