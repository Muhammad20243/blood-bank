<?php

namespace App\Models;

use App\Models\DonationRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hospital extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'contact_number',
        'address',
        'gov_id',
        'verified',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function gov(): BelongsTo
    {
        return $this->belongsTo(Govs::class);
    }
    public function donationRequests(): HasMany
    {
        return $this->hasMany(DonationRequest::class);
    }
}
