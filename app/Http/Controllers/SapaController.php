<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Virgie Oktavian Ramadhan';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}