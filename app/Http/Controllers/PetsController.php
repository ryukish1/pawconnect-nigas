<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PetsController extends Controller
{
    public function index()
{
    // Fetch only pets that are either available or reserved
    $pets = Pet::whereIn('status', ['available', 'reserved', 'adopted'])->get();

    return view('user_pets', compact('pets'));
}


}
