<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = DB::table('mahasiswa')->get();
        return view('mahasiswa', ['data' => $data]);
    }

    public function tambah(Request $request)
    {
        DB::table('mahasiswa')->insert([
            'nama' => $request->nama,
            'jurusan' => $request->jurusan
        ]);

        return redirect('/');
    }
}