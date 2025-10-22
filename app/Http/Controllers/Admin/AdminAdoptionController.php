<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionRequest;
use Illuminate\Http\Request;

class AdminAdoptionController extends Controller
{
    /**
     * Display all adoption requests.
     */
    public function index()
    {
        $requests = AdoptionRequest::with(['pet', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pages.adoptions', compact('requests'));
    }

    /**
     * Approve an adoption request.
     */
    public function approve($id)
    {
        $request = AdoptionRequest::findOrFail($id);
        
        // Update request status
        $request->update(['status' => 'approved']);
        
        // Mark pet as adopted
        $request->pet->update(['status' => 'adopted']);
        
        // Decline any other pending requests for the same pet
        AdoptionRequest::where('pet_id', $request->pet_id)
            ->where('id', '!=', $request->id)
            ->where('status', 'pending')
            ->update(['status' => 'declined']);

        return redirect()->route('admin.adoptions')
            ->with('success', 'Adoption request approved successfully!');
    }

    /**
     * Decline an adoption request.
     */
    public function decline($id)
    {
        $request = AdoptionRequest::findOrFail($id);
        
        // Update request status
        $request->update(['status' => 'declined']);
        
        // Mark pet as available again
        $request->pet->update(['status' => 'available']);

        return redirect()->route('admin.adoptions')
            ->with('success', 'Adoption request declined. Pet is now available again.');
    }

    /**
     * Show adoption request details.
     */
    public function show($id)
    {
        $request = AdoptionRequest::with(['pet', 'user'])->findOrFail($id);
        
        return view('admin.pages.adoption-details', compact('request'));
    }
}
