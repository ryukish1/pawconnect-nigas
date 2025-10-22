<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\AdoptionRequest;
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
        if (!$pet->isAvailable()) {
            return redirect()->route('pets.index')
                ->with('error', 'This pet is no longer available for adoption.');
        }
        
        // Check if user already has a pending request for this pet
        $existingRequest = AdoptionRequest::where('user_id', Auth::id())
            ->where('pet_id', $petId)
            ->where('status', 'pending')
            ->first();
            
        if ($existingRequest) {
            return redirect()->route('pets.index')
                ->with('info', 'You already have a pending adoption request for this pet.');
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
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'reason' => 'required|string|max:1000',
            'message' => 'nullable|string|max:500',
            'terms' => 'required|accepted',
        ]);
        
        $pet = Pet::findOrFail($petId);
        
        // Check if pet is still available
        if (!$pet->isAvailable()) {
            return redirect()->route('pets.index')
                ->with('error', 'This pet is no longer available for adoption.');
        }
        
        // Check if user already has a pending request for this pet
        $existingRequest = AdoptionRequest::where('user_id', Auth::id())
            ->where('pet_id', $petId)
            ->where('status', 'pending')
            ->first();
            
        if ($existingRequest) {
            return redirect()->route('pets.index')
                ->with('info', 'You already have a pending adoption request for this pet.');
        }
        
        // Create adoption request with comprehensive message
        $comprehensiveMessage = "Full Name: " . $request->full_name . "\n";
        $comprehensiveMessage .= "Email: " . $request->email . "\n";
        $comprehensiveMessage .= "Phone: " . $request->phone . "\n";
        $comprehensiveMessage .= "Address: " . $request->address . "\n";
        $comprehensiveMessage .= "Reason for Adoption: " . $request->reason . "\n";
        if ($request->message) {
            $comprehensiveMessage .= "Additional Message: " . $request->message;
        }
        
        AdoptionRequest::create([
            'user_id' => Auth::id(),
            'pet_id' => $petId,
            'message' => $comprehensiveMessage,
            'status' => 'pending',
        ]);
        
        // Put pet on hold
        $pet->update(['status' => 'on_hold']);
        
        return redirect()->route('pets.index')
            ->with('success', 'Adoption request submitted successfully! Pet is now on hold pending admin approval.');
    }
    
    /**
     * Show adoption history for authenticated user
     */
    public function index()
    {
        $requests = AdoptionRequest::with('pet')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('adoption.history', compact('requests'));
    }
}
