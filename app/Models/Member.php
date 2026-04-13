<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'no_telepon', 'poin'];

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class);
    }
}