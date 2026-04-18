<?php
// app/Http/Controllers/AdminDashboardController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Owner;
use App\Models\Developer;
use App\Models\Offer;
use App\Models\Channel;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'owners_count' => Owner::count(),
            'developers_count' => Developer::count(),
            'offers_count' => Offer::count(),
            'channels_count' => Channel::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
    
    public function users()
    {
        $users = User::with(['developer', 'owner'])->paginate(20);
        return view('admin.users.index', compact('users'));
    }
    
    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'state' => 'required|in:admin,owner,developer,user'
        ]);
        
        $user->update(['state' => $request->state]);
        
        return redirect()->back()->with('success', 'Роль пользователя обновлена');
    }
}