<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'state'
    ];
    
    protected $hidden = ['password', 'remember_token'];
    
    // Связи
    public function developer()
    {
        return $this->hasOne(Developer::class);
    }
    
    public function owner()
    {
        return $this->hasOne(Owner::class);
    }
    
    // Проверка ролей
    public function isAdmin()
    {
        return $this->state === 'admin';
    }
    
    public function isOwner()
    {
        return $this->state === 'owner';
    }
    
    public function isDeveloper()
    {
        return $this->state === 'developer';
    }
    
    // Дополнительные полезные методы
    public function hasRole($role)
    {
        return $this->state === $role;
    }
    
    public function getRoleDisplayName()
    {
        return match($this->state) {
            'admin' => 'Администратор',
            'owner' => 'Рекламодатель',
            'developer' => 'Веб-мастер',
            default => 'Пользователь'
        };
    }
}