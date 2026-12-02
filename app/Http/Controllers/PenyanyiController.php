<?php

namespace App\Http\Controllers;

use App\Models\Penyanyi;
use Illuminate\Http\Request;

class PenyanyiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('penyanyi.index', [
            'title'     => 'Penyanyi',
            'penyanyis' => Penyanyi::withCount('albums')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('penyanyi.create', [
            'title' => 'Tambah Data Penyanyi',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string',
            'negara'      => 'required|string',
            'genre_utama' => 'required|string',
            'tahun_debut' => 'required|integer|min:1900|max:' . date('Y'),
            'bio'         => 'nullable|string',
        ], [
            'nama.required' => 'Nama penyanyi wajib diisi.',
            'nama.string'   => 'Nama penyanyi harus berupa teks.',

            'negara.required' => 'Negara wajib diisi.',
            'negara.string'   => 'Negara harus berupa teks.',

            'genre_utama.required' => 'Genre utama wajib diisi.',
            'genre_utama.string'   => 'Genre utama harus berupa teks.',

            'tahun_debut.required' => 'Tahun debut wajib diisi.',
            'tahun_debut.integer'  => 'Tahun debut harus berupa angka.',
            'tahun_debut.min'      => 'Tahun debut minimal :min.',
            'tahun_debut.max'      => 'Tahun debut maksimal :max.',

            'bio.string' => 'Bio harus berupa teks.',
        ]);

        Penyanyi::create($validated);

        return to_route('penyanyi.index')->withSuccess('Data Penyanyi Berhasil Ditambahkan');
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penyanyi $penyanyi)
    {
        return view('penyanyi.edit', [
            'title'    => 'Edit Data Penyanyi',
            'penyanyi' => $penyanyi,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penyanyi $penyanyi)
    {
        $validated = $request->validate([
            'nama'        => 'required|string',
            'negara'      => 'required|string',
            'genre_utama' => 'required|string',
            'tahun_debut' => 'required|integer|min:1900|max:' . date('Y'),
            'bio'         => 'nullable|string',
        ], [
            'nama.required' => 'Nama penyanyi wajib diisi.',
            'nama.string'   => 'Nama penyanyi harus berupa teks.',

            'negara.required' => 'Negara wajib diisi.',
            'negara.string'   => 'Negara harus berupa teks.',

            'genre_utama.required' => 'Genre utama wajib diisi.',
            'genre_utama.string'   => 'Genre utama harus berupa teks.',

            'tahun_debut.required' => 'Tahun debut wajib diisi.',
            'tahun_debut.integer'  => 'Tahun debut harus berupa angka.',
            'tahun_debut.min'      => 'Tahun debut minimal :min.',
            'tahun_debut.max'      => 'Tahun debut maksimal :max.',

            'bio.string' => 'Bio harus berupa teks.',
        ]);

        $penyanyi->update($validated);

        return to_route('penyanyi.index')->withSuccess('Data Penyanyi Berhasil Diubah');
    }
    
    /**
     * Display the specified resource.
    */
    public function show(Penyanyi $penyanyi)
    {
        $penyanyi->load('albums');
        
        return view('penyanyi.show', [
            'title'    => 'Detail Penyanyi ' . $penyanyi->nama,
            'penyanyi' => $penyanyi,
            ]);
            }
            /**
             * Remove the specified resource from storage.
             */
            public function destroy(Penyanyi $penyanyi)
            {
                $penyanyi->delete();
        
                return to_route('penyanyi.index')->withSuccess('Data Penyanyi Berhasil Dihapus');
            }
            
}