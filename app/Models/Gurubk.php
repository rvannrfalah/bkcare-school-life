<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gurubk extends Model
{
    protected $table = 'gurubks';

    protected $fillable = [
        'user_id',
        'nama_gurubk',
        'nip',
        'no_hp',
        'email',
        'jk',
        'image',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'pendidikan_terakhir',
        'password_plain',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

        protected static function boot()
    {
        parent::boot();

        static::deleting(function ($gurubk) {
            if ($gurubk->user) {
                $gurubk->user->delete();
            }
        });
    }

    public function konselings()
    {
        return $this->hasMany(Konseling::class, 'gurubks_id');
    }
}

