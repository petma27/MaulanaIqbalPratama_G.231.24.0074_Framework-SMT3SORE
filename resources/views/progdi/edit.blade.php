@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Program Studi</h2>
    <form action="{{ route('progdi.update', $progdi->id_progdi) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Program Studi</label>
            <input type="text" name="nm_progdi" value="{{ $progdi->nm_progdi }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Fakultas</label>
            <input type="text" name="nm_fakultas" value="{{ $progdi->nm_fakultas }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Update</button>
        <a href="{{ route('progdi.index') }}" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
@endsection
