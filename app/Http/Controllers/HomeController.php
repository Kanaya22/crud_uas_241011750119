<?php

namespace App\Http\Controllers;

use App\Models\Minuman;

class HomeController extends Controller
{
    public function index()
    {

        $minuman = Minuman::all();

        return view('welcome', compact('minuman'));

    }
}