<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestDonor extends Model
{
    use HasFactory;
    protected $fillable = ['request_id', 'donor_id', 'status', 'donation_date'];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function donationRequest(): BelongsTo
    {
        return $this->belongsTo(DonationRequest::class, 'request_id');
    }
}
