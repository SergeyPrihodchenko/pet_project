<?php
// app/Models/Channel.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    protected $fillable = ['name'];
    
    public function owners()
    {
        return $this->belongsToMany(Owner::class, 'owner_channel')
                    ->withTimestamps();
    }
    
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
}