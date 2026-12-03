<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mhs_19251981_Gurun;

class Mahasiswa_19251981_Controller extends Controller
{
    public function index()
    {
        $mahasiswa = Mhs_19251981_Gurun::latest()->paginate(10);
        return view('mahasiswa.index', compact('mahasiswa'));
    }
    
    public function create()
    {
        return view('mahasiswa.inputmhs');
    }

    public function store(Request $request )
    {
        $validatedData = $request->validate([
            'nim' => 'required',
            'nama' => 'required|max:255',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'whatsapp' => 'required'
        ]);

        Mhs_19251981_Gurun::create($validatedData);

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil disimpan.');
    }

}