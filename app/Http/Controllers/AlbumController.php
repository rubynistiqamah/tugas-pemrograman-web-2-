<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Penyanyi;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('album.index', [
            'title'  => 'Album',
            'albums' => Album::with('penyanyi')->latest()->get(),
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('album.create', [
            'title'     => 'Tambah Data Album',
            'penyanyis' => Penyanyi::orderBy('nama')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'penyanyi_id'  => 'required|exists:penyanyis,id',
            'judul'        => 'required|string',
            'tahun_rilis'  => 'required|integer|min:1900|max:' . date('Y'),
            'label'        => 'required|string',
            'jumlah_track' => 'required|integer|min:1',
            'tipe'         => 'required|in:Album,EP,Single',
            'durasi_total' => 'required|integer|min:1',
            'deskripsi'    => 'nullable|string',
        ], [
            'penyanyi_id.required' => 'Penyanyi wajib dipilih.',
            'penyanyi_id.exists'   => 'Penyanyi yang dipilih tidak ditemukan.',

            'judul.required' => 'Judul album wajib diisi.',
            'judul.string'   => 'Judul album harus berupa teks.',

            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'tahun_rilis.integer'  => 'Tahun rilis harus berupa angka.',
            'tahun_rilis.min'      => 'Tahun rilis minimal :min.',
            'tahun_rilis.max'      => 'Tahun rilis maksimal :max.',

            'label.required' => 'Label wajib diisi.',
            'label.string'   => 'Label harus berupa teks.',

            'jumlah_track.required' => 'Jumlah track wajib diisi.',
            'jumlah_track.integer'  => 'Jumlah track harus berupa angka.',
            'jumlah_track.min'      => 'Jumlah track minimal :min.',

            'tipe.required' => 'Tipe wajib dipilih.',
            'tipe.in'       => 'Tipe harus Album, EP, atau Single.',

            'durasi_total.required' => 'Durasi total wajib diisi.',
            'durasi_total.integer'  => 'Durasi total harus berupa angka.',
            'durasi_total.min'      => 'Durasi total minimal :min menit.',

            'deskripsi.string' => 'Deskripsi harus berupa teks.',
        ]);

        Album::create($validated);

        return to_route('album.index')->withSuccess('Data Album Berhasil Ditambahkan');
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Album $album)
    {
        return view('album.edit', [
            'title'     => 'Edit Data Album',
            'album'     => $album,
            'penyanyis' => Penyanyi::orderBy('nama')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'penyanyi_id'  => 'required|exists:penyanyis,id',
            'judul'        => 'required|string',
            'tahun_rilis'  => 'required|integer|min:1900|max:' . date('Y'),
            'label'        => 'required|string',
            'jumlah_track' => 'required|integer|min:1',
            'tipe'         => 'required|in:Album,EP,Single',
            'durasi_total' => 'required|integer|min:1',
        ], [
            'penyanyi_id.required' => 'Penyanyi wajib dipilih.',
            'penyanyi_id.exists'   => 'Penyanyi yang dipilih tidak ditemukan.',

            'judul.required' => 'Judul album wajib diisi.',
            'judul.string'   => 'Judul album harus berupa teks.',

            'tahun_rilis.required' => 'Tahun rilis wajib diisi.',
            'tahun_rilis.integer'  => 'Tahun rilis harus berupa angka.',
            'tahun_rilis.min'      => 'Tahun rilis minimal :min.',
            'tahun_rilis.max'      => 'Tahun rilis maksimal :max.',

            'label.required' => 'Label wajib diisi.',
            'label.string'   => 'Label harus berupa teks.',

            'jumlah_track.required' => 'Jumlah track wajib diisi.',
            'jumlah_track.integer'  => 'Jumlah track harus berupa angka.',
            'jumlah_track.min'      => 'Jumlah track minimal :min.',

            'tipe.required' => 'Tipe wajib dipilih.',
            'tipe.in'       => 'Tipe harus Album, EP, atau Single.',

            'durasi_total.required' => 'Durasi total wajib diisi.',
            'durasi_total.integer'  => 'Durasi total harus berupa angka.',
            'durasi_total.min'      => 'Durasi total minimal :min menit.',
        ]);

        $album->update($validated);

        return to_route('album.index')->withSuccess('Data Album Berhasil Diubah');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Album $album)
    {
        $album->delete();

        return to_route('album.index')->withSuccess('Data Album Berhasil Dihapus');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Album $album)
    {
        $album->load('penyanyi');

        return view('album.show', [
            'title' => 'Detail Album ' . $album->judul,
            'album' => $album,
        ]);
    }
}
