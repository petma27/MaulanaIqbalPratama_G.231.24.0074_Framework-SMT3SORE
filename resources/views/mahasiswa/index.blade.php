@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Data Mahasiswa USM</h2>

    <!-- Form Search -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form class="row g-2" method="GET" action="{{ route('search') }}">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari NIK / Nama / NIM" value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pesan sukses / error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabel Mahasiswa -->
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Tempat / Tgl Lahir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswa as $index => $mhs)
                <tr>
                    <td>{{ $mahasiswa->firstItem() + $index }}</td>
                    <td>{{ $mhs->nik }}</td>
                    <td>{{ $mhs->nama_mahasiswa }}</td>
                    <td>{{ $mhs->tempat_lahir }} / {{ \Carbon\Carbon::parse($mhs->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>
                        @if(empty($mhs->nim))
                            <!-- Belum daftar ulang -->
                            <a href="{{ route('mahasiswa.daftar', $mhs->id) }}" class="btn btn-primary btn-sm rounded-pill px-4">Belum DU</a>
                        @else
                            <!-- Sudah daftar ulang -->
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Sudah Daftar Ulang</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Data mahasiswa tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {!! $mahasiswa->links('pagination::bootstrap-5') !!}
    </div>
</div>
@endsection
