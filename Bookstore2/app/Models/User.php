<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * 🧾 Kolom yang bisa diisi (mass assignment)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin | customer
    ];

    /**
     * 🔒 Kolom yang disembunyikan saat model di-serialize ke JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * 🕒 Casting otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * 🔑 Setter: hash password otomatis setiap kali diset
     */
    public function setPasswordAttribute($value): void
    {
        if (!empty($value)) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    /**
     * 🧩 Setter: role default otomatis 'customer' jika belum diisi
     */
    public function setRoleAttribute($value): void
    {
        $this->attributes['role'] = $value ?: 'customer';
    }

    /**
     * 🧠 Helper: cek apakah user adalah admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * 👤 Helper: cek apakah user adalah customer
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * 🔍 Scope: ambil hanya user yang admin
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * 🔍 Scope: ambil hanya user yang customer
     */
    public function scopeCustomer($query)
    {
        return $query->where('role', 'customer');
    }

    /**
     * 🛒 Relasi: satu user bisa punya banyak order
     * (optional, aktifkan kalau model Order sudah ada)
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * 🛍️ Relasi: satu user bisa punya satu cart (optional)
     */
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }
}
