<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use Illuminate\Support\Facades\Auth;

class AdoptionController extends Controller
{
    /**
     * Show the adoption form for a specific pet
     */
    public function show($petId)
    {
        $pet = Pet::findOrFail($petId);
        
        // Check if pet is available for adoption
        if ($pet->status !== 'available') {
            return redirect()->route('pets.index')
                ->with('error', 'This pet is no longer available for adoption.');
        }
        
        return view('adoption.form', compact('pet'));
    }
    
    /**
     * Process the adoption application
     */
    public function store(Request $request, $petId)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'reason' => 'required|string|max:1000',
        ]);
        
        $pet = Pet::findOrFail($petId);
        
        // Check if pet is still available
        if ($pet->status !== 'available') {
            return redirect()->route('pets.index')
                ->with('error', 'This pet is no longer available for adoption.');
        }
        
        // Here you would typically save the adoption application to a database
        // For now, we'll just update the pet status to 'reserved'
        $pet->update(['status' => 'reserved']);
        
        return redirect()->route('pets.index')
            ->with('success', 'Your adoption application has been submitted successfully! We will contact you soon.');
    }
    
    /**
     * Show adoption history for authenticated user
     */
    public function index()
    {
        // This would show the user's adoption applications
        return view('adoption.history');
    }
}
