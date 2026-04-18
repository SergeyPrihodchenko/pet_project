<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Связь с рекламодателем
    public function owner()
    {
        return $this->hasOne(Owner::class);
    }

        // Связь с разработчиком
    public function developer()
    {
        return $this->hasOne(Developer::class);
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
}
