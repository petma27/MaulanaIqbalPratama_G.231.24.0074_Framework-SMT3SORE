<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PribadiController extends Controller
{
    public function index(){
        $pribadis = DB::table('pribadi')->orderBy('id','desc')->paginate(5);
        return view('pribadi.index', compact('pribadis'));
    }

    public function create(){
        return view('pribadi.create');
    }

    public function store(Request $request){
        $request->validate([
            'nik'=>'required|unique:pribadi,nik',
            'nama_mahasiswa'=>'required',
            'tempat_lahir'=>'required',
            'tanggal_lahir'=>'required|date'
        ]);

        DB::table('pribadi')->insert([
            'nik'=>$request->nik,
            'nama_mahasiswa'=>$request->nama_mahasiswa,
            'tempat_lahir'=>$request->tempat_lahir,
            'tanggal_lahir'=>$request->tanggal_lahir
        ]);

        return redirect()->route('pribadi.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id){
        $pribadi = DB::table('pribadi')->where('id',$id)->first();
        return view('pribadi.edit', compact('pribadi'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'nik'=>'required|unique:pribadi,nik,'.$id,
            'nama_mahasiswa'=>'required',
            'tempat_lahir'=>'required',
            'tanggal_lahir'=>'required|date'
        ]);

        DB::table('pribadi')->where('id',$id)->update([
            'nik'=>$request->nik,
            'nama_mahasiswa'=>$request->nama_mahasiswa,
            'tempat_lahir'=>$request->tempat_lahir,
            'tanggal_lahir'=>$request->tanggal_lahir
        ]);

        return redirect()->route('pribadi.index')->with('success','Data berhasil diupdate');
    }

    public function destroy($id){
        DB::table('pribadi')->where('id',$id)->delete();
        return redirect()->route('pribadi.index')->with('success','Data berhasil dihapus');
    }
}
