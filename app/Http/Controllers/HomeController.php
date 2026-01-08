<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\Ia;
use App\Models\Moa;
use App\Models\Mou;
use Illuminate\Http\Request;

class HomeController extends Controller
{
     public function index(Request $request)
    {
        // $fakultas = Fakultas::orderBy('nama_fakultas')->get(); 
        // $mous = Mou::with(['partner', 'fakultas'])->latest()->get();
        // $moas = Moa::with(['partner', 'fakultas'])->latest()->get();
        // $ias  = Ia::with('fakultas')->latest()->get();

        $fakultas = Fakultas::orderBy('nama_fakultas')->get();

        $selectedFakultas = $request->input('fakultas');

        $mous = Mou::with(['partner', 'fakultas'])->where('status', 'Aktif');
        $moas = Moa::with(['partner', 'fakultas'])->where('status', 'Aktif');
        $ias  = Ia::with(['partner', 'fakultas'])->where('status', 'Aktif');

        if ($selectedFakultas) {
            $mous->whereHas('fakultas', function ($q) use ($selectedFakultas) {
                $q->where('nama_fakultas', $selectedFakultas);
            });
            $moas->whereHas('fakultas', function ($q) use ($selectedFakultas) {
                $q->where('nama_fakultas', $selectedFakultas);
            });
            $ias->whereHas('fakultas', function ($q) use ($selectedFakultas) {
                $q->where('nama_fakultas', $selectedFakultas);
            });
        }

        $mous = $mous->latest()->get();
        $moas = $moas->latest()->get();
        $ias  = $ias->latest()->get();


        return view('home.index', compact('fakultas', 'mous', 'moas', 'ias', 'selectedFakultas'));
    }
}
