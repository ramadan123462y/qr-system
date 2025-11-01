<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Registration extends Model
{
    use HasFactory;
    protected $fillable = [
        'email',
        'full_name',
        'phone',
        'university',
        'major',
        'academic_year',
        'governorate',
        'subscription_type',
        'payment_screenshot',
        'comment',
        'status',
    ];

    protected $casts = [
        'status' => RegistrationStatus::class,
    ];

    public function items()
    {
        return $this->belongsToMany(Item::class, 'registration_item')
            ->withTimestamps();
    }
}
