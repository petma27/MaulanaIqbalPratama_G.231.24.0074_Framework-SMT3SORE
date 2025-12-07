<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgdiController extends Controller
{
    /**
     * Tampilkan daftar progdi
     */
    public function index()
    {
        $progdis = DB::table('progdis')->orderBy('id_progdi', 'desc')->paginate(5);
        return view('progdi.index', compact('progdis'));
    }

    /**
     * Form tambah progdi
     */
    public function create()
    {
        return view('progdi.create');
    }

    /**
     * Simpan progdi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nm_progdi' => 'required',
            'nm_fakultas' => 'required',
        ]);

        DB::table('progdis')->insert([
            'nm_progdi' => $request->nm_progdi,
            'nm_fakultas' => $request->nm_fakultas,
        ]);

        return redirect()->route('progdi.index')->with('success', 'Program studi berhasil ditambahkan!');
    }

    /**
     * Form edit progdi
     */
    public function edit($id)
    {
        $progdi = DB::table('progdis')->where('id_progdi', $id)->first();
        return view('progdi.edit', compact('progdi'));
    }

    /**
     * Update data progdi
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nm_progdi' => 'required',
            'nm_fakultas' => 'required',
        ]);

        DB::table('progdis')->where('id_progdi', $id)->update([
            'nm_progdi' => $request->nm_progdi,
            'nm_fakultas' => $request->nm_fakultas,
        ]);

        return redirect()->route('progdi.index')->with('success', 'Program studi berhasil diperbarui!');
    }

    /**
     * Hapus progdi
     */
    public function destroy($id)
    {
        DB::table('progdis')->where('id_progdi', $id)->delete();
        return redirect()->route('progdi.index')->with('success', 'Program studi berhasil dihapus!');
    }
}
