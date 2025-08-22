<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'deskripsi',
        'user_id'
    ];

    protected $hidden = [
        'created_at',
    'updated_at',
    'email_verified_at',
    'kelas_id',
    ];

    public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
}

}
