<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\berita;

class BerandaController extends Controller
{
    public function index()
    {
        #migration->model disini
        $beritas = berita::all();
        return view('beranda', compact('beritas'));
    }
}
