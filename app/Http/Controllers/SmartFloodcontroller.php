<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SmartFloodcontroller extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function proses(Request $request)
    {
        $kecamatan = $request->input('kecamatan');
        $Teknologi    = $request->Teknologi ('IoT');
      

        return view('kecamatan', compact('nama', 'umur', 'alamat'));
    }
}