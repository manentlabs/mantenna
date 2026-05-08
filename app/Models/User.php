<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
		'username',
        'email',
        'password',
        'role_id',
        'last_login',
        'is_online',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke Role
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
	
	 public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'anggota_id'); 
        // 'anggota_id' = foreign key di tabel transaksi
    }
}
