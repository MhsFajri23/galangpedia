<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Disesuaikan dengan tabel `users` yang sudah ada:
 * id, username, email, password_hash, role, created_at
 */
class User extends Authenticatable
{
    protected $table = 'users';

    // Tabel hanya punya created_at (diisi manual), tidak punya updated_at.
    public $timestamps = false;

    protected $hidden = ['password_hash'];

    // Beri tahu Laravel bahwa password ada di kolom `password_hash`.
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    // Tabel tidak punya kolom remember_token -> fitur "ingat saya" dimatikan.
    public function getRememberTokenName()
    {
        return '';
    }
}
