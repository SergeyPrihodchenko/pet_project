<?php
// app/Http/Controllers/DeveloperOfferController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;

class DeveloperOfferController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:developer');
    }
    
    public function index()
    {
        // Веб-мастер видит все офферы
        $offers = Offer::with(['owner', 'channel'])->paginate(20);
        
        return view('developer.offers.index', compact('offers'));
    }
    
    public function show(Offer $offer)
    {
        return view('developer.offers.show', compact('offer'));
    }
}