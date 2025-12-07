<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index(){
        $mahasiswa = DB::table('pribadi')
            ->select('pribadi.id','pribadi.nik','pribadi.nama_mahasiswa','pribadi.tempat_lahir','pribadi.tanggal_lahir','mahasiswas.nim','progdis.nm_progdi','progdis.nm_fakultas')
            ->leftJoin('mahasiswas','pribadi.id','=','mahasiswas.id_pri')
            ->leftJoin('progdis','mahasiswas.id_pro','=','progdis.id_progdi')
            ->orderBy('pribadi.id','desc')
            ->paginate(5);
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function daftar($id){
        $pribadi = DB::table('pribadi')->where('id',$id)->first();
        $progdi = DB::table('progdis')->get();
        return view('mahasiswa.daftar', compact('pribadi','progdi'));
    }

    public function store(Request $request){
        $request->validate([
            'id_pri'=>'required',
            'id_pro'=>'required',
            'nim'=>'required|unique:mahasiswas,nim',
        ]);

        // Cek apakah mahasiswa sudah daftar ulang
        $exists = DB::table('mahasiswas')->where('id_pri', $request->id_pri)->first();
        if($exists){
            return redirect()->back()->with('error','Mahasiswa sudah daftar ulang.');
        }

        DB::table('mahasiswas')->insert([
            'id_pri'=>$request->id_pri,
            'id_pro'=>$request->id_pro,
            'nim'=>$request->nim
        ]);

        return redirect()->route('mahasiswa.index')->with('success','Mahasiswa berhasil daftar ulang');
    }

    public function search(Request $request){
        $keyword = $request->search;
        $mahasiswa = DB::table('pribadi')
            ->select('pribadi.id','pribadi.nik','pribadi.nama_mahasiswa','pribadi.tempat_lahir','pribadi.tanggal_lahir','mahasiswas.nim','progdis.nm_progdi','progdis.nm_fakultas')
            ->leftJoin('mahasiswas','pribadi.id','=','mahasiswas.id_pri')
            ->leftJoin('progdis','mahasiswas.id_pro','=','progdis.id_progdi')
            ->where(function($query) use ($keyword){
                $query->where('pribadi.nama_mahasiswa','like',"%$keyword%")
                      ->orWhere('pribadi.nik','like',"%$keyword%")
                      ->orWhere('mahasiswas.nim','like',"%$keyword%");
            })
            ->paginate(5);
        return view('mahasiswa.index', compact('mahasiswa'));
    }
}
