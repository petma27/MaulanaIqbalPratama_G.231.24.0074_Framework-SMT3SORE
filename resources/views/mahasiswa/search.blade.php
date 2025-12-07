@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Halaman Mahasiswa USM</h2>
    <hr>

```
<!-- Form Search -->
<form class="form mb-3" method="GET" action="{{ route('search') }}">
    <div class="row">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Cari NIK / Nama / NIM" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </div>
</form>

<!-- Pesan sukses -->
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Tabel Mahasiswa -->
<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>No.</th>
            <th>NIK</th>
            <th>Nama Mahasiswa</th>
            <th>Tempat / Tgl Lahir</th>
            <th width="180px">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($mahasiswa as $index => $mhs)
            <tr>
                <td>{{ $mahasiswa->firstItem() + $index }}</td>
                <td>{{ $mhs->nik }}</td>
                <td>{{ $mhs->nama_mahasiswa }}</td>
                <td>{{ $mhs->tempat_lahir }} / {{ $mhs->tanggal_lahir }}</td>
                <td>
                    @if(empty($mhs->nim))
                        <a href="{{ route('mahasiswa.daftar', $mhs->id) }}" class="btn btn-primary btn-sm">Belum DU</a>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>Sudah DU</button>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Data mahasiswa tidak ditemukan.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination -->
{!! $mahasiswa->links() !!}
```

</div>
@endsection
