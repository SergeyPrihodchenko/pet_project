<?php
// app/Http/Controllers/Owner/OwnerOfferController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Owner;
use App\Models\Channel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerOfferController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Если админ, показываем все офферы (без проверки профиля)
        if ($user->isAdmin()) {
            $offers = Offer::with(['owner', 'channel'])->paginate(15);
            return view('owner.offers.index', compact('offers'));
        }
        
        // Для рекламодателя проверяем наличие профиля
        if ($user->isOwner()) {
            $owner = $user->owner;
            
            // Если профиля нет, создаем его автоматически
            if (!$owner) {
                $owner = Owner::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => 'Не указан'
                ]);
            }
            
            $offers = $owner->offers()->with('channel')->paginate(15);
            return view('owner.offers.index', compact('offers'));
        }
        
        // Если пользователь не имеет нужной роли
        abort(403, 'У вас нет доступа к этому разделу');
    }
    
    public function create()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $channels = Channel::all();
            $owners = Owner::all(); // Для выбора рекламодателя
            return view('owner.offers.create', compact('channels', 'owners'));
        }
        
        if ($user->isOwner()) {
            $owner = $user->owner;
            
            if (!$owner) {
                $owner = Owner::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => 'Не указан'
                ]);
            }
            
            $channels = Channel::all();
            return view('owner.offers.create', compact('channels'));
        }
        
        abort(403);
    }
    
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'geo' => 'required|string|max:255',
            'description' => 'required|string',
            'url' => 'required|url',
            'channel_id' => 'required|exists:channels,id'
        ]);
        
        // Для админа - можно выбрать owner_id
        if ($user->isAdmin()) {
            $ownerId = $request->owner_id;
            
            if (!$ownerId) {
                return redirect()->back()
                    ->with('error', 'Выберите рекламодателя')
                    ->withInput();
            }
        } else {
            // Для обычного рекламодателя
            $owner = $user->owner;
            
            if (!$owner) {
                return redirect()->back()
                    ->with('error', 'Профиль рекламодателя не найден')
                    ->withInput();
            }
            
            $ownerId = $owner->id;
        }
        
        Offer::create([
            ...$validated,
            'owner_id' => $ownerId
        ]);
        
        return redirect()->route('owner.offers.index')
            ->with('success', 'Оффер успешно создан');
    }
    
    public function edit(Offer $offer)
    {
        $user = Auth::user();
        $channels = Channel::all();
        
        // Админ может редактировать любой оффер
        if ($user->isAdmin()) {
            $owners = Owner::all();
            return view('owner.offers.edit', compact('offer', 'channels', 'owners'));
        }
        
        // Проверяем, что оффер принадлежит текущему пользователю
        $owner = $user->owner;
        
        if (!$owner || $offer->owner_id !== $owner->id) {
            abort(403, 'У вас нет прав на редактирование этого оффера');
        }
        
        return view('owner.offers.edit', compact('offer', 'channels'));
    }
    
    public function update(Request $request, Offer $offer)
    {
        $user = Auth::user();
        
        // Админ может редактировать любой оффер
        if (!$user->isAdmin()) {
            // Проверяем, что оффер принадлежит текущему пользователю
            $owner = $user->owner;
            
            if (!$owner || $offer->owner_id !== $owner->id) {
                abort(403, 'У вас нет прав на редактирование этого оффера');
            }
        }
        
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'geo' => 'required|string|max:255',
            'description' => 'required|string',
            'url' => 'required|url',
            'channel_id' => 'required|exists:channels,id'
        ]);
        
        // Для админа - можно изменить владельца
        if ($user->isAdmin() && $request->has('owner_id')) {
            $offer->owner_id = $request->owner_id;
        }
        
        $offer->update($validated);
        
        return redirect()->route('owner.offers.index')
            ->with('success', 'Оффер обновлен');
    }
    
    public function destroy(Offer $offer)
    {
        $user = Auth::user();
        
        // Админ может удалить любой оффер
        if (!$user->isAdmin()) {
            // Проверяем, что оффер принадлежит текущему пользователю
            $owner = $user->owner;
            
            if (!$owner || $offer->owner_id !== $owner->id) {
                abort(403, 'У вас нет прав на удаление этого оффера');
            }
        }
        
        $offer->delete();
        
        return redirect()->route('owner.offers.index')
            ->with('success', 'Оффер удален');
    }
}