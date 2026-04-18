<?php
// app/Http/Controllers/OwnerOfferController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Channel;
use Illuminate\Http\Request;

class OwnerOfferController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:owner');
    }
    
    public function index()
    {
        $owner = auth()->user()->owner;
        $offers = $owner->offers()->with('channel')->paginate(15);
        
        return view('owner.offers.index', compact('offers'));
    }
    
    public function create()
    {
        $channels = Channel::all();
        return view('owner.offers.create', compact('channels'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'geo' => 'required|string|max:255',
            'description' => 'required|string',
            'url' => 'required|url',
            'channel_id' => 'required|exists:channels,id'
        ]);
        
        $owner = auth()->user()->owner;
        
        Offer::create([
            ...$validated,
            'owner_id' => $owner->id
        ]);
        
        return redirect()->route('owner.offers.index')
            ->with('success', 'Оффер успешно создан');
    }
    
    public function edit(Offer $offer)
    {
        $this->authorize('update', $offer);
        
        $channels = Channel::all();
        return view('owner.offers.edit', compact('offer', 'channels'));
    }
    
    public function update(Request $request, Offer $offer)
    {
        $this->authorize('update', $offer);
        
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'geo' => 'required|string|max:255',
            'description' => 'required|string',
            'url' => 'required|url',
            'channel_id' => 'required|exists:channels,id'
        ]);
        
        $offer->update($validated);
        
        return redirect()->route('owner.offers.index')
            ->with('success', 'Оффер обновлен');
    }
    
    public function destroy(Offer $offer)
    {
        $this->authorize('delete', $offer);
        
        $offer->delete();
        
        return redirect()->route('owner.offers.index')
            ->with('success', 'Оффер удален');
    }
}