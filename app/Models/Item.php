<?php

namespace App\Models;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'value',
        'description',
    ];

    public function registrations()
    {
        return $this->belongsToMany(Registration::class, 'registration_item')
            ->withTimestamps();
    }
}
