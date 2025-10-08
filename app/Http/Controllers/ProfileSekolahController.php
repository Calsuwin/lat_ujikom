<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileSekolahController extends Controller
{
    public function index()
    {
        #migration->model disini
        return view('profile');
    }
}
