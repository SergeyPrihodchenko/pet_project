<?php
// app/Models/Owner.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company_name', 'user_id'
    ];
    
    // Связи
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function offers()
    {
        return $this->hasMany(Offer::class, 'owner_id');
    }
    
    public function channels()
    {
        return $this->belongsToMany(Channel::class, 'owner_channel')
                    ->withTimestamps();
    }
}