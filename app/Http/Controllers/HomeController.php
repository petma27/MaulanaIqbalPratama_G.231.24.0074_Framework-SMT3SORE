<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Hitung jumlah mahasiswa
        $totalMahasiswa = DB::table('pribadi')->count(); // semua data pribadi
        $totalDU = DB::table('mahasiswas')->count(); // yang sudah daftar ulang

        $data = [
            'labels' => ['Data Mahasiswa', 'Sudah Daftar Ulang'],
            'data' => [$totalMahasiswa, $totalDU],
        ];

        return view('home.index', compact('data'));
    }
}
