<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $dataSiswa = Siswa::all();
        return view('siswa.index', compact('dataSiswa'));
    }
    //
}
