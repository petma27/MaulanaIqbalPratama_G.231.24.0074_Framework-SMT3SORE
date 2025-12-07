@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Ulang Mahasiswa Baru</h2>
    <hr>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_pri" value="{{ $pribadi->id }}">

        <div class="form-group">
            <label>Program Studi</label>
            <select name="id_pro" class="form-control" required>
                <option value="">-- Pilih Program Studi --</option>
                @foreach($progdi as $pro)
                    <option value="{{ $pro->id_progdi }}">{{ $pro->nm_progdi }} / {{ $pro->nm_fakultas }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
        </div>

        <div class="form-group">
            <label>NIK</label>
            <input type="text" class="form-control" value="{{ $pribadi->nik }}" disabled>
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" class="form-control" value="{{ $pribadi->nama_mahasiswa }}" disabled>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
