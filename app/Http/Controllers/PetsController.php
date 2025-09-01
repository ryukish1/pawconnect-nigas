<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PetsController extends Controller
{
    public function index()
    {
        // tatawag sa user_pets.blade.php
        return view('user_pets');
    }
}
