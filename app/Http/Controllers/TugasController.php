<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $semua_tugas = Tugas::all();
        $belum_selesai = $semua_tugas->where('status', false);
        $selesai_selesai = $semua_tugas->where('status', true);
        return view('tugas.index', compact('belum_selesai', 'selesai_selesai'));
    }
    public function store(Request $request)
    {
        Tugas::create([
            'nama_tugas' => $request->nama_tugas,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
        ]);
        return redirect('/tugas');
    }
    public function selesai(Tugas $tugas)
    {
        $tugas->update(['status' => true]);
        return redirect('/tugas');
    }
    
    public function hapus(Tugas $tugas)
    {
        $tugas->delete();
        return redirect('/tugas');
    }

}
