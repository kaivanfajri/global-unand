<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KerjasamaController extends Controller
{
    //
    public function index() {
        return view('landing_page.kerjasama');
    }
}
