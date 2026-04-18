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
    
    public function offers(Request $request)
    {
        $query = Offer::with(['owner', 'channel']);
        
        // Поиск по названию компании
        if ($request->filled('search')) {
            $query->where('company_name', 'like', '%' . $request->search . '%');
        }
        
        // Фильтр по рекламодателю
        if ($request->filled('owner_id')) {
            $query->where('owner_id', $request->owner_id);
        }
        
        // Фильтр по каналу
        if ($request->filled('channel_id')) {
            $query->where('channel_id', $request->channel_id);
        }
        
        $offers = $query->latest()->paginate(20);
        
        // Для фильтров
        $owners = Owner::all();
        $channels = Channel::all();
        
        return view('admin.offers.index', compact('offers', 'owners', 'channels'));
    }
    
    public function channels()
    {
        $channels = Channel::withCount('offers')->get();
        return view('admin.channels.index', compact('channels'));
    }
    
    public function storeChannel(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:channels,name'
        ]);
        
        Channel::create(['name' => $request->name]);
        
        return redirect()->route('admin.channels')
            ->with('success', 'Канал успешно добавлен');
    }
    
    public function updateChannel(Request $request, Channel $channel)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:channels,name,' . $channel->id
        ]);
        
        $channel->update(['name' => $request->name]);
        
        return redirect()->route('admin.channels')
            ->with('success', 'Канал успешно обновлен');
    }
    
    public function destroyChannel(Channel $channel)
    {
        // Проверяем, есть ли связанные офферы
        if ($channel->offers()->count() > 0) {
            return redirect()->route('admin.channels')
                ->with('error', 'Нельзя удалить канал, так как с ним связаны офферы');
        }
        
        $channel->delete();
        
        return redirect()->route('admin.channels')
            ->with('success', 'Канал успешно удален');
    }
}