<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class sensorController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function proses(Request $request)
    {
        $dayeuhkolot = $request->input('dayeuhkolot');
        $baleendah = $request->input('baleendah');
        $majalaya = $request->input('majalaya');

        return view('hasil', compact('nama', 'umur', 'alamat'));
    }
}
