<?php

namespace App\Models;

use App\Models\DonationRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BloodType extends Model
{
    use HasFactory;
    protected $fillable = ['type'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function donationRequests(): HasMany
    {
        return $this->hasMany(DonationRequest::class);
    }
    
}
