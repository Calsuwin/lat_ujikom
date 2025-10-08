<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\eskul;
class EskulController extends Controller
{
    public function index()
    {
        $eskuls = eskul::all();
        return view('eskul', compact('eskuls'));
    }
}
