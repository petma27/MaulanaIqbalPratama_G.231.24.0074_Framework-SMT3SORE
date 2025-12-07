@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Program Studi</h2>
    <a href="{{ route('progdi.create') }}" class="btn btn-primary mb-3">Tambah Progdi</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>No.</th>
                <th>Nama Program Studi</th>
                <th>Fakultas</th>
                <th width="180px">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($progdis as $index => $p)
                <tr>
                    <td>{{ $progdis->firstItem() + $index }}</td>
                    <td>{{ $p->nm_progdi }}</td>
                    <td>{{ $p->nm_fakultas }}</td>
                    <td>
                        <a href="{{ route('progdi.edit', $p->id_progdi) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('progdi.destroy', $p->id_progdi) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin dihapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Data progdi kosong</td></tr>
            @endforelse
        </tbody>
    </table>

    {!! $progdis->links() !!}
</div>
@endsection
