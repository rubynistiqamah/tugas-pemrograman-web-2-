<?php

namespace App\Http\Controllers;

use App\Models\Penyanyi;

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
}