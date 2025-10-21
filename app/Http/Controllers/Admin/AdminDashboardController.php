<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pet;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get total counts
        $totalUsers = User::count();
        $totalPets = Pet::count();
        $adoptedPets = Pet::where('status', 'adopted')->count();
        $availablePets = Pet::where('status', 'available')->count();
        
        // Get adoption rate data
        $adoptionData = $this->fetchAdoptionData('daily');
        
        return view('admin.pages.dashboard', compact(
            'totalUsers', 
            'totalPets', 
            'adoptedPets', 
            'availablePets',
            'adoptionData'
        ));
    }
    
    public function getAdoptionData(Request $request)
    {
        $period = $request->get('period', 'daily');
        
        $data = $this->fetchAdoptionData($period);
        
        return response()->json($data);
    }
    
    private function fetchAdoptionData($period)
    {
        $now = now();
        
        switch ($period) {
            case 'daily':
                $data = [];
                for ($i = 6; $i >= 0; $i--) {
                    $date = $now->copy()->subDays($i);
                    $adopted = Pet::where('status', 'adopted')
                        ->whereDate('updated_at', $date->format('Y-m-d'))
                        ->count();
                    $data[] = [
                        'date' => $date->format('M d'),
                        'adopted' => $adopted
                    ];
                }
                break;
                
            case 'weekly':
                $data = [];
                for ($i = 11; $i >= 0; $i--) {
                    $startOfWeek = $now->copy()->subWeeks($i)->startOfWeek();
                    $endOfWeek = $now->copy()->subWeeks($i)->endOfWeek();
                    $adopted = Pet::where('status', 'adopted')
                        ->whereBetween('updated_at', [$startOfWeek, $endOfWeek])
                        ->count();
                    $data[] = [
                        'date' => $startOfWeek->format('M d') . ' - ' . $endOfWeek->format('M d'),
                        'adopted' => $adopted
                    ];
                }
                break;
                
            case 'monthly':
                $data = [];
                for ($i = 11; $i >= 0; $i--) {
                    $startOfMonth = $now->copy()->subMonths($i)->startOfMonth();
                    $endOfMonth = $now->copy()->subMonths($i)->endOfMonth();
                    $adopted = Pet::where('status', 'adopted')
                        ->whereBetween('updated_at', [$startOfMonth, $endOfMonth])
                        ->count();
                    $data[] = [
                        'date' => $startOfMonth->format('M Y'),
                        'adopted' => $adopted
                    ];
                }
                break;
                
            default:
                $data = [];
        }
        
        return $data;
    }

    public function users()
    {
        $users = User::all(); // fetch all users
        return view('admin.pages.users', compact('users'));
    }

    public function pets()
    {
        // fetch pets if needed
        return view('admin.pages.pets');
    }
    public function editUser(User $user)
    {
      return view('admin.pages.edit-user', compact('user'));
    }

    public function destroyUser(User $user)
    {
    $user->delete();
    return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }


}

