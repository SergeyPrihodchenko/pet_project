<?php
// app/Http/Controllers/Developer/DeveloperOfferController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;

class DeveloperOfferController extends Controller
{
    // Убираем middleware из конструктора, переносим в маршруты
    // или используем другой синтаксис
    
    public function index(Request $request)
    {
        $query = Offer::with(['owner', 'channel']);
        
        // Поиск по названию компании или описанию
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Фильтр по каналу
        if ($request->filled('channel')) {
            $query->where('channel_id', $request->channel);
        }
        
        $offers = $query->latest()->paginate(12);
        
        return view('developer.offers.index', compact('offers'));
    }
    
    public function show(Offer $offer)
    {
        $offer->load(['owner', 'channel']);
        return view('developer.offers.show', compact('offer'));
    }
}