<?php
// app/Models/Offer.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'company_name', 'geo', 'description', 'url', 
        'owner_id', 'channel_id'
    ];
    
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
    
    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }
}