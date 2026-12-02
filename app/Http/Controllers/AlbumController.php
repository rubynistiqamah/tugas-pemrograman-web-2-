<?php

namespace App\Http\Controllers;

use App\Models\Album;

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
}
