<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nisn', 'address', 'phone', 'birth_date',
        'major_id', 'batch_id', 'last_education', 'current_job'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}