<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = ['year', 'description'];

    public function alumnis()
    {
        return $this->hasMany(Alumni::class);
    }
}