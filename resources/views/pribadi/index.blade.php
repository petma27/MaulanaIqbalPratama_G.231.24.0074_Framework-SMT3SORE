@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Data Pribadi Mahasiswa</h2>
    <a href="{{ route('pribadi.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>NIK</th>
                <th>Nama Mahasiswa</th>
                <th>Tempat / Tanggal Lahir</th>
                <th width="200px">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pribadis as $index => $pr)
            <tr>
                <td>{{ $pribadis->firstItem() + $index }}</td>
                <td>{{ $pr->nik }}</td>
                <td>{{ $pr->nama_mahasiswa }}</td>
                <td>{{ $pr->tempat_lahir }} / {{ $pr->tanggal_lahir }}</td>
                <td>
                    <a class="btn btn-warning btn-sm" href="{{ route('pribadi.edit', $pr->id) }}">Edit</a>
                    <form action="{{ route('pribadi.destroy', $pr->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">Data kosong</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    {!! $pribadis->links() !!}
</div>
@endsection
