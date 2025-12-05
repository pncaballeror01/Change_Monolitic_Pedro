<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petition; // <--- Importante

class PagesController extends Controller
{
    public function home()
    {
        $petitions = \App\Models\Petition::latest()->take(3)->get();
        return view('pages.home', compact('petitions'));
    }
}
